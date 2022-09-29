<?php

namespace Tests\Feature\Services;

use App\Events\Lead\Expand;
use App\Models\Application\Business;
use App\Models\Application\Kind;
use App\Models\Application\Lead;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Part as PartEnum;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Services\LeadExpandService;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class LeadExpandServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use WithFaker;

    /** @test */
    public function it_can_run_the_lead_expand_service()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create();

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();
    }

    /** @test */
    public function it_should_have_expanded_attribute_to_one_when_lead_expand_service_is_ran()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create();

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
            ->assertJsonFragment([
                'expanded' => 1,
            ]);
    }

    /**
     * @test
     * @dataProvider leadRequiredFieldsProvider
     */
    public function it_should_validate_lead_required_fields(string $databaseField, string $payloadField, string $applicationType = null)
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create([
            $databaseField => null,
        ]);

        if ($applicationType) {
            $lead->update(['application_type' => $applicationType]);
        }

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertStatus(Response::HTTP_BAD_REQUEST)
            ->assertJsonFragment([
                'message' => "Expansion failed. Lead data insufficient. (Missing required field: {$payloadField})",
            ]);
    }

    /**
     * @test
     * @dataProvider commercialApplicationTypesProvider
     * @dataProvider nonCommercialApplicationTypesProvider
     */
    public function should_have_related_resources_when_expanded(string $applicationType, bool $isCommercial)
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create([
            'application_type' => $applicationType,
            'person_1_part' => $isCommercial ? $this->faker->word() : null,
        ]);

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        tap($lead->fresh(), function (Lead $lead) use ($isCommercial) {
            $this->assertTrue($lead->application->loan()->exists());
            $this->assertTrue($lead->application->people()->exists());

            if ($isCommercial) {
                $this->assertTrue($lead->application->businesses()->exists());
            }
        });
    }

    /** @test */
    public function should_have_draft_status_and_active_stage_when_form_is_scenario()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create([
            'form' => Form::scenario()->value,
        ]);

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertTrue($lead->fresh()->application->where([
            'status' => ApplicationStatus::draft(),
            'stage' => ApplicationStage::active(),
        ])->exists());
    }

    /** @test */
    public function should_not_able_to_run_expand_service_on_non_existing_lead()
    {
        $this
            ->patchJson(route('api:v1:leads.update', ['9999999', 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => '99999',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertNotFound();
    }

    /** @test */
    public function should_fire_expand_event_when_service_is_ran()
    {
        Event::fake();

        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create();

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        Event::assertDispatched(Expand::class);
    }

    /** @test */
    public function should_have_updated_related_loan_details()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create();

        $this->assertNull($lead->application->loan);

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertTrue($lead->application->loan()->where([
            'loan_type' => $lead->loan_type,
            'finance_for_business_purposes' => $lead->finance_for_business_purposes,
        ])->exists());
    }

    /** @test */
    public function should_have_correct_mapping_from_lead_to_people_resource()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create();

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertTrue($lead->application->people()->where([
            'kind_id' => LeadExpandService::INDIVIDUAL_PEOPLE_RESOURCE_KIND,
            'first_name' => $lead->person_1_first_name,
            'last_name' => $lead->person_1_last_name,
            'email' => $lead->person_1_email,
            'mobile_phone' => $lead->person_1_mobile,
            'other_phone' => $lead->person_1_other_phone,
        ])->exists());
    }

    /**
     * @test
     * @dataProvider commercialApplicationTypesProvider
     */
    public function should_have_updated_business_abn_number_and_gst_registered_from_lead_when_loan_type(string $applicationType)
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create([
            'application_type' => $applicationType,
            'person_1_part' => $this->faker()->word(),
        ]);

        $this->assertSame(0, $lead->application->businesses()->count());

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $this->assertTrue($lead->application->businesses()->where([
            'abn_number' => $lead->business_1_abn_number,
            'gst_registered' => $lead->business_1_gst_registered,
        ])->exists());
    }

    /** @test */
    public function should_have_correct_related_parts_when_commercial_company_application_type()
    {
        $lead = factory(Lead::class)->create([
            'application_type' => 'Commercial - Company',
            'person_1_part' => PartEnum::director()->value,
        ]);

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')));

        $parentPart = $lead->application->businesses->first();

        $this->assertTrue(Part::where([
            'application_id' => $lead->application_id,
            'kind_id'  => $lead->person_1_part,
            'parent_partable_id' => $parentPart->getKey(),
            'parent_partable_type' => 'businesses',
            'child_partable_id' => $lead->application->people->first()->getKey(),
            'child_partable_type' => 'people',
        ])->exists());
    }

    /** @test */
    public function should_have_correct_related_parts_when_commercial_partnership_application_type()
    {
        $lead = factory(Lead::class)->create([
            'application_type' => 'Commercial - Partnership',
            'person_1_part' => LeadExpandService::PARTNER_PARTS_RESOURCE_KIND,
        ]);

        $lead->application->businesses()->delete();

        factory(Business::class)->create([
            'kind_id' => LeadExpandService::PARTNER_PARTS_RESOURCE_KIND,
            'application_id' => $lead->application_id,
        ]);

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $parentPart = $lead->application->businesses()->firstWhere('kind_id', LeadExpandService::PARTNER_PARTS_RESOURCE_KIND);

        $this->assertTrue(Part::where([
            'application_id' => $lead->application_id,
            'kind_id'  => $lead->person_1_part,
            'parent_partable_id' => $parentPart->getKey(),
            'parent_partable_type' => 'businesses',
            'child_partable_id' => $lead->application->people->first()->getKey(),
            'child_partable_type' => 'people',
        ])->exists());
    }

    /** @test */
    public function should_have_correct_related_parts_when_commercial_trust_individual_trustee_application_type()
    {
        $lead = factory(Lead::class)->create([
            'application_type' => 'Commercial - Trust - Individual Trustee',
            'person_1_part' => LeadExpandService::TRUSTEE_PARTS_RESOURCE_KIND,
        ]);

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $parentPart = $lead->application->businesses->first();

        $this->assertTrue(Part::where([
            'application_id' => $lead->application_id,
            'kind_id'  => $lead->person_1_part,
            'parent_partable_id' => $parentPart->getKey(),
            'parent_partable_type' => 'businesses',
            'child_partable_id' => $lead->application->people->first()->getKey(),
            'child_partable_type' => 'people',
        ])->exists());
    }

    /** @test */
    public function should_have_correct_related_parts_when_commercial_trust_company_trustee_application_type()
    {
        $lead = factory(Lead::class)->create([
            'application_type' => 'Commercial - Trust - Company Trustee',
            'person_1_part' => PartEnum::director()->value,
        ]);

        $lead->application->businesses()->delete();

        factory(Business::class)->create([
            'kind_id' => LeadExpandService::COMPANY_BUSINESSES_RESOURCE_KIND,
            'application_id' => $lead->application_id,
        ]);

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $parentPart = $lead->application->businesses->firstWhere('kind_id', LeadExpandService::COMPANY_BUSINESSES_RESOURCE_KIND);

        $this->assertTrue(Part::where([
            'application_id' => $lead->application_id,
            'kind_id'  => $lead->person_1_part,
            'parent_partable_id' => $parentPart->getKey(),
            'parent_partable_type' => 'businesses',
            'child_partable_id' => $lead->application->people->first()->getKey(),
            'child_partable_type' => 'people',
        ])->exists());
    }

    /** @test */
    public function should_create_related_address_and_occupancy_with_current_occupancy_situation_when_having_address_fields()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create();

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertTrue($lead->application->addresses()->where([
            'street_number'     => $lead->person_1_address_1_street_number,
            'street_name'       => $lead->person_1_address_1_street_name,
            'street_type'       => $lead->person_1_address_1_street_type,
            'suburb'            => $lead->person_1_address_1_suburb,
            'state'             => $lead->person_1_address_1_state,
            'postcode'          => $lead->person_1_address_1_postcode,
            'country'           => $lead->person_1_address_1_country,
        ])->exists());

        $this->assertTrue($lead->application->occupancies()->where([
            'address_id' => $lead->application->addresses->first()->getKey(),
            'occupancy_situation' => 'Current',
        ])->exists());
    }

    /** @test */
    public function should_not_create_related_address_and_occupancy_with_current_occupancy_situation_when_it_doesnt_have_address_fields()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->state('without-address')->create();

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertTrue($lead->application->addresses()->doesntExist());
        $this->assertTrue($lead->application->occupancies()->doesntExist());
    }

    /** @test */
    public function should_create_related_purchase_with_purchase_1_kind_when_having_lead_purchase_fields()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->state('with-purchase-fields')->create([
            'purchase_1_kind' => Kind::firstWhere('resource', 'purchases')->getKey(),
        ]);

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertTrue($lead->application->purchases()->where([
            'kind_id' => $lead->purchase_1_kind,
            'purchase_price' => $lead->purchase_1_purchase_price,
            'nvic' => $lead->purchase_1_nvic,
            'year_of_manufacture' => $lead->purchase_1_year_of_manufacture,
            'make' => $lead->purchase_1_make,
            'model' => $lead->purchase_1_model,
            'variant' => $lead->purchase_1_variant,
        ])->exists());
    }

    /** @test */
    public function should_not_create_related_purchase_with_no_lead_purchase_fields()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create();

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertTrue($lead->application->purchases()->doesntExist());
    }

    /** @test */
    public function should_not_create_related_address_with_no_lead_address_fields()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->state('without-address')->create();

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        $this->assertTrue($lead->application->addresses()->doesntExist());
        $this->assertTrue($lead->application->occupancies()->doesntExist());
    }

    /** @test */
    public function should_not_allow_non_existing_lead()
    {
        $this
            ->patchJson(route('api:v1:leads.update', ['999999', 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => '999999',
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertNotFound();
    }

    /**
     * @test
     * @dataProvider resourceTypeProvider
     */
    public function should_not_allow_non_lead_type($resourceType)
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create();

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => $resourceType,
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonFragment([
                'message' => "Resource type {$resourceType} is not supported by this endpoint.",
            ]);
    }

    /** @test */
    public function should_be_able_to_accept_capitalized_payg_in_commercial_payg_chattel_mortgage_application_type()
    {
        /** @var \App\Models\Application\Lead $lead */
        $lead = factory(Lead::class)->create([
            'application_type' => 'Commercial - PAYG Chattel Mortgage',
        ]);

        $this
            ->patchJson(route('api:v1:leads.update', [$lead->getKey(), 'run-expand' => 1]), [
                'data' => [
                    'type' => 'leads',
                    'id'   => (string) $lead->getKey(),
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();
    }

    public function resourceTypeProvider(): iterable
    {
        yield 'Application' => ['applications'];
        yield 'Loan'        => ['loans'];
        yield 'Kind'        => ['kinds'];
        yield 'People'      => ['people'];
    }

    public function leadRequiredFieldsProvider(): iterable
    {
        yield 'Application Type' => ['application_type', 'application-type'];
        yield 'Loan Type' => ['loan_type', 'loan-type'];
        yield 'Person 1 First Name' => ['person_1_first_name', 'person-1-first-name'];
        yield 'Person 1 Last Name' => ['person_1_last_name', 'person-1-last-name'];
        yield 'Person 1 Part with Commercial Company Application Type' => ['person_1_part', 'person-1-part', 'Commercial - Company'];
        yield 'Person 1 Part with Commercial Trust Company Trustee Application Type' => ['person_1_part', 'person-1-part', 'Commercial - Trust - Company Trustee'];
    }

    public function commercialApplicationTypesProvider(): iterable
    {
        yield 'Commercial Company' => ['Commercial - Company', true];
        yield 'Commercial Partnership' => ['Commercial - Partnership', true];
        yield 'Commercial Trust Individual Trustee' => ['Commercial - Trust - Individual Trustee', true];
        yield 'Commercial Trust Company Trustee' => ['Commercial - Trust - Company Trustee', true];
    }

    public function nonCommercialApplicationTypesProvider(): iterable
    {
        yield 'Consumer Individual' => ['Consumer - Individual', false];
        yield 'Consumer Individual Non Borrowing Spouse' => ['Consumer - Individual - Non Borrowing Spouse', false];
        yield 'Consumer Join' => ['Consumer - Joint', false];
    }
}
