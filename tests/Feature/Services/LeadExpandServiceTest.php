<?php

declare(strict_types=1);

use App\Events\Lead\Expand;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Kind;
use App\Models\Application\Lead;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Services\LeadExpandService;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    WithFaker::class,
)->group('Services');

it('can run the lead expand service', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();
});

it('should have expanded attribute to one when lead expand service is ran', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonFragment([
            'expanded' => 1,
        ]);
});

/** @var \App\Models\Application\Lead $lead */
it('should validate lead required fields', function (string $databaseField, string $payloadField, ?string $applicationType = null) {
    $lead = Lead::factory()->create(array_merge([
        'application_type' => ApplicationType::consumerIndividual()->value,
        'loan_type' => LoanType::assetFinance()->value,
        'person_1_first_name' => 'John',
        'person_1_last_name' => 'Doe',
    ], [
        $databaseField => null,
    ]));

    if ($applicationType) {
        $lead->update(['application_type' => $applicationType]);
    }

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(Response::HTTP_BAD_REQUEST)
        ->assertJsonFragment([
            'detail' => "Expansion failed. Lead data insufficient. (Missing required field: {$payloadField})",
        ]);
})->with('leadRequiredFieldsProvider');

test('should have related resources when expanded', function (string $applicationType, bool $isCommercial) {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create([
        'application_type' => $applicationType,
        'person_1_part' => $isCommercial ? $this->faker->word() : null,
    ]);

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    tap($lead->fresh(), function (Lead $lead) use ($isCommercial) {
        expect($lead->application->loan()->count())->toBe(1);
        expect($lead->application->people()->exists())->toBeTrue();

        if ($isCommercial) {
            expect($lead->application->businesses()->exists())->toBeTrue();
        }
    });
})->with('commercialApplicationTypesProvider', 'nonCommercialApplicationTypesProvider');

test('should have draft status and active stage when form is scenario', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create([
        'form' => Form::scenario()->value,
    ]);

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($lead->fresh()->application->where([
        'status' => ApplicationStatus::draft(),
        'stage' => ApplicationStage::active(),
    ])->exists())->toBeTrue();
});

test('should not able to run expand service on non existing lead', function () {
    $this
        ->patchJson(route('api:v1:leads.update', ['9999999', 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => '99999',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertNotFound();
});

test('should fire expand event when service is ran', function () {
    Event::fake();

    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    Event::assertDispatched(Expand::class);
});

test('should have updated related loan details', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create();

    expect($lead->application->loan)->toBeNull();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($lead->application->loan()->where([
        'loan_type' => $lead->loan_type,
        'finance_for_business_purposes' => $lead->finance_for_business_purposes,
    ])->exists())->toBeTrue();
});

test('should have correct mapping from lead to people resource', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($lead->application->people()->where([
        'kind_id' => LeadExpandService::INDIVIDUAL_PEOPLE_RESOURCE_KIND,
        'first_name' => $lead->person_1_first_name,
        'last_name' => $lead->person_1_last_name,
        'email' => $lead->person_1_email,
        'mobile_phone' => $lead->person_1_mobile,
        'other_phone' => $lead->person_1_other_phone,
    ])->exists())->toBeTrue();
});

test('should have updated business abn number and gst registered from lead when loan type', function (string $applicationType) {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create([
        'application_type' => $applicationType,
        'person_1_part' => $this->faker()->word(),
    ]);

    expect($lead->application->businesses()->count())->toBe(0);

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    expect($lead->application->businesses()->where([
        'abn_number' => $lead->business_1_abn_number,
        'gst_registered' => $lead->business_1_gst_registered,
    ])->exists())->toBeTrue();
})->with('commercialApplicationTypesProvider');

test('should have correct related parts when commercial company application type', function () {
    /** @var \App\Models\Application\Lead */
    $lead = Lead::factory()->create([
        'application_type' => 'Commercial - Company',
        'person_1_part' => (string) PartKind::director(),
    ]);

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    $parentPart = $lead->application->businesses->first();

    expect(Part::where([
        'application_id' => $lead->application_id,
        'kind_id' => $lead->person_1_part,
        'parent_partable_id' => $parentPart->getKey(),
        'parent_partable_type' => 'businesses',
        'child_partable_id' => $lead->application->people->first()->getKey(),
        'child_partable_type' => 'people',
    ])->exists())->toBeTrue();
});

test('should have correct related parts when commercial partnership application type', function () {
    $lead = Lead::factory()->create([
        'application_type' => 'Commercial - Partnership',
        'person_1_part' => LeadExpandService::PARTNER_PARTS_RESOURCE_KIND,
    ]);

    $lead->application->businesses()->delete();

    Business::factory()->create([
        'kind_id' => LeadExpandService::PARTNER_PARTS_RESOURCE_KIND,
        'application_id' => $lead->application_id,
    ]);

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    $parentPart = $lead->application->businesses()->firstWhere('kind_id', LeadExpandService::PARTNER_PARTS_RESOURCE_KIND);

    expect(Part::where([
        'application_id' => $lead->application_id,
        'kind_id' => $lead->person_1_part,
        'parent_partable_id' => $parentPart->getKey(),
        'parent_partable_type' => 'businesses',
        'child_partable_id' => $lead->application->people->first()->getKey(),
        'child_partable_type' => 'people',
    ])->exists())->toBeTrue();
});

test('should have correct related parts when commercial trust individual trustee application type', function () {
    $lead = Lead::factory()->create([
        'application_type' => 'Commercial - Trust - Individual Trustee',
        'person_1_part' => LeadExpandService::TRUSTEE_PARTS_RESOURCE_KIND,
    ]);

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    $parentPart = $lead->application->businesses->first();

    expect(Part::where([
        'application_id' => $lead->application_id,
        'kind_id' => $lead->person_1_part,
        'parent_partable_id' => $parentPart->getKey(),
        'parent_partable_type' => 'businesses',
        'child_partable_id' => $lead->application->people->first()->getKey(),
        'child_partable_type' => 'people',
    ])->exists())->toBeTrue();
});

test('should have correct related parts when commercial trust company trustee application type', function () {
    $lead = Lead::factory()->create([
        'application_type' => 'Commercial - Trust - Company Trustee',
        'person_1_part' => PartKind::director()->value,
    ]);

    $lead->application->businesses()->delete();

    Business::factory()->create([
        'kind_id' => LeadExpandService::COMPANY_BUSINESSES_RESOURCE_KIND,
        'application_id' => $lead->application_id,
    ]);

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    $parentPart = $lead->application->businesses->firstWhere('kind_id', LeadExpandService::COMPANY_BUSINESSES_RESOURCE_KIND);

    expect(Part::where([
        'application_id' => $lead->application_id,
        'kind_id' => $lead->person_1_part,
        'parent_partable_id' => $parentPart->getKey(),
        'parent_partable_type' => 'businesses',
        'child_partable_id' => $lead->application->people->first()->getKey(),
        'child_partable_type' => 'people',
    ])->exists())->toBeTrue();
});

test('should create related address and occupancy with current occupancy situation when having address fields', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($lead->application->addresses()->where([
        'street_number' => $lead->person_1_address_1_street_number,
        'street_name' => $lead->person_1_address_1_street_name,
        'street_type' => $lead->person_1_address_1_street_type,
        'suburb' => $lead->person_1_address_1_suburb,
        'state' => $lead->person_1_address_1_state,
        'postcode' => $lead->person_1_address_1_postcode,
        'country' => $lead->person_1_address_1_country,
    ])->exists())->toBeTrue();

    expect($lead->application->occupancies()->where([
        'address_id' => $lead->application->addresses->first()->getKey(),
        'occupancy_situation' => 'Current',
    ])->exists())->toBeTrue();
});

test('should not create related address and occupancy with current occupancy situation when it doesnt have address fields', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->withoutAddress()->create();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($lead->application->addresses()->doesntExist())->toBeTrue();
    expect($lead->application->occupancies()->doesntExist())->toBeTrue();
});

test('should create related purchase with purchase 1 kind when having lead purchase fields', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->withPurchaseFields()->create([
        'purchase_1_kind' => Kind::firstWhere('resource', 'purchases')->getKey(),
    ]);

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($lead->application->purchases()->where([
        'kind_id' => $lead->purchase_1_kind,
        'purchase_price' => $lead->purchase_1_purchase_price,
        'nvic' => $lead->purchase_1_nvic,
        'year_of_manufacture' => $lead->purchase_1_year_of_manufacture,
        'make' => $lead->purchase_1_make,
        'model' => $lead->purchase_1_model,
        'variant' => $lead->purchase_1_variant,
    ])->exists())->toBeTrue();
});

test('should not create related purchase with no lead purchase fields', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($lead->application->purchases()->doesntExist())->toBeTrue();
});

test('should not create related address with no lead address fields', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->withoutAddress()->create();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();

    expect($lead->application->addresses()->doesntExist())->toBeTrue();
    expect($lead->application->occupancies()->doesntExist())->toBeTrue();
});

test('should not allow non existing lead', function () {
    $this
        ->patchJson(route('api:v1:leads.update', ['999999', 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => '999999',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertNotFound();
});

test('should not allow non lead type', function ($resourceType) {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create();

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => $resourceType,
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonFragment([
            'detail' => "Resource type {$resourceType} is not supported by this endpoint.",
        ]);
})->with('resourceTypeProvider');

test('should be able to accept capitalized payg in commercial payg chattel mortgage application type', function () {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create([
        'application_type' => 'Commercial - PAYG Chattel Mortgage',
    ]);

    $this
        ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
            'data' => [
                'type' => 'leads',
                'id' => (string) $lead->getKey(),
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();
});

it('does not expand an already expanded lead', function () {
    $lead = Lead::factory()
        ->for(Application::factory()->has(Loan::factory()))
        ->expanded()
        ->create();

    app(LeadExpandService::class, [
        'data' => $lead->application,
        'isQueryService' => false,
    ])->expandTo($lead);

    expect($lead->application->loan()->count())->toBe(1);
});

dataset('resourceTypeProvider', function () {
    yield 'Application' => ['applications'];

    yield 'Loan' => ['loans'];

    yield 'Kind' => ['kinds'];

    yield 'People' => ['people'];
});

dataset('leadRequiredFieldsProvider', function () {
    yield 'Application Type' => ['application_type', 'application-type'];

    yield 'Loan Type' => ['loan_type', 'loan-type'];

    yield 'Person 1 First Name' => ['person_1_first_name', 'person-1-first-name'];

    yield 'Person 1 Last Name' => ['person_1_last_name', 'person-1-last-name'];
});

dataset('commercialApplicationTypesProvider', function () {
    yield 'Commercial Company' => ['Commercial - Company', true];

    yield 'Commercial Partnership' => ['Commercial - Partnership', true];

    yield 'Commercial Trust Individual Trustee' => ['Commercial - Trust - Individual Trustee', true];

    yield 'Commercial Trust Company Trustee' => ['Commercial - Trust - Company Trustee', true];
});

dataset('nonCommercialApplicationTypesProvider', function () {
    yield 'Consumer Individual' => ['Consumer - Individual', false];

    yield 'Consumer Individual Non Borrowing Spouse' => ['Consumer - Individual - Non Borrowing Spouse', false];

    yield 'Consumer Join' => ['Consumer - Joint', false];
});
