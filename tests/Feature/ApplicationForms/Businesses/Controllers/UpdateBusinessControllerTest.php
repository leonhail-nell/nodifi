<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Businesses\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;

use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()
        ->withLoan()
        ->create([
            'owner_user_id' => $this->actor->id,
        ]);

    $this->application->businesses()->save(
        $this->business = Business::factory()
            ->primaryCompanyBusiness()
            ->withAddress()
            ->create()
    );
});

it('authorises the endpoint', function () {
    $this->application
        ->forceFill([
            'owner_user_id' => $this->resolveActor('admin')->id,
        ])
        ->save();

    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $this->application->businesses->first()->id,
        ]),
        data: [
            'entityType' => Kinds\Business::trust()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertForbidden();
});

it('updates the business', function () {
    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $this->application->businesses->first()->id,
        ]),
        data: [
            'entityType' => Kinds\Business::trust()->value,
            'industry' => AnzsicDescription::Beekeeping->value,
            'address' => [
                'streetNumber' => '1',
                'streetName' => 'Two',
                'streetType' => 'Road',
                'suburb' => 'Three Suburb',
                'postcode' => '5000',
                'state' => State::southAustralia()->value,
            ],
            'abn' => '19619419028',
            'acn' => '619419028',
            'legalEntityName' => 'Bees Pty Ltd',
            'businessName' => 'Bees',
            'website' => 'https://bees.com',
            'businessNotes' => 'I like bees.',
            'abnRegistrationDate' => '2019-06-24',
            'gstRegistrationDate' => '2020-06-24',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(BusinessData::class);
        });

    expect($this->application->refresh()->businesses->first())
        ->kind_type->toBe(Kinds\Business::trust())
        ->trust_type->toBeNull()
        ->abn_number->toBe('19619419028')
        ->acn_number->toBe('619419028')
        ->business_legal_name->toBe('Bees Pty Ltd')
        ->registered_business_name->toBe('Bees')
        ->anzsic_code->toBe(AnzsicDescription::Beekeeping->toCode())
        ->website->toBe('https://bees.com')
        ->date_registered_abn->timestamp->toBe(Date::parse('2019-06-24')->timestamp)
        ->date_registered_gst->timestamp->toBe(Date::parse('2020-06-24')->timestamp)
        ->notes->toBe('I like bees.');
});

it('updates the business with a trust type', function () {
    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $this->application->businesses->first()->id,
        ]),
        data: [
            'entityType' => Kinds\Business::trust()->value,
            'trustType' => TrustType::UnitTrust->value,
            'industry' => AnzsicDescription::Beekeeping->value,
            'address' => [
                'streetNumber' => '1',
                'streetName' => 'Two',
                'streetType' => 'Road',
                'suburb' => 'Three Suburb',
                'postcode' => '5000',
                'state' => State::southAustralia()->value,
            ],
            'abn' => '19619419028',
            'acn' => '619419028',
            'legalEntityName' => 'Bees Pty Ltd',
            'businessName' => 'Bees',
            'website' => 'https://bees.com',
            'businessNotes' => 'I like bees.',
            'abnRegistrationDate' => '2019-06-24',
            'gstRegistrationDate' => '2020-06-24',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(BusinessData::class);
        });

    expect($this->application->refresh()->businesses->first())
        ->kind_type->toBe(Kinds\Business::trust())
        ->trust_type->toBe(TrustType::UnitTrust)
        ->abn_number->toBe('19619419028')
        ->acn_number->toBe('619419028')
        ->business_legal_name->toBe('Bees Pty Ltd')
        ->registered_business_name->toBe('Bees')
        ->anzsic_code->toBe(AnzsicDescription::Beekeeping->toCode())
        ->website->toBe('https://bees.com')
        ->date_registered_abn->timestamp->toBe(Date::parse('2019-06-24')->timestamp)
        ->date_registered_gst->timestamp->toBe(Date::parse('2020-06-24')->timestamp)
        ->notes->toBe('I like bees.');
});

it('validates the endpoint', function () {
    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $this->application->businesses->first()->id,
        ]),
        data: [
            'entityType' => 'bee entity',
            'industry' => 'beemanship',
            'address' => [
                'postcode' => '50001',
                'state' => 'North Dakota',
            ],
            'abnRegistrationDate' => 'asdf',
            'gstRegistrationDate' => 'asdf',
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'industry',
            'address.postcode',
            'address.state',
            'entityType',
            'abnRegistrationDate',
            'gstRegistrationDate'
        );
});

it('can update the entity type', function () {
    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $this->application->businesses->first()->id,
        ]),
        data: [
            'entityType' => Kinds\Business::trust()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertOk();

    expect($this->application
        ->businesses
        ->first()
        ->refresh()
        ->kind_type
    )->toBe(Kinds\Business::trust());
});

it('removes the linked parts of the business record if entity type has changed', function () {
    $business1 = $this->application->primaryBusiness();

    $part1 = $this->application->parts()->save(
        Part::factory()->individualPriority1()->make()
    );

    $part1->parent()->associate($this->application->loan);
    $part1->child()->associate($business1);
    $part1->save();

    $person1 = $this->application->people()->save(
        Person::factory()->make()
    );

    $part2 = $this->application->parts()->save(
        Part::factory()->director()->make()
    );

    $part2->parent()->associate($business1);
    $part2->child()->associate($person1);
    $part2->save();

    expect(Part::where('parent_partable_id', $business1->id)->count())->toBe(1);
    expect($business1->kind_id, Kinds\Business::company()->value);

    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $business1->id,
        ]),
        data: [
            'entityType' => Kinds\Business::partnership()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertOk();

    expect(Part::where('parent_partable_id', $business1->id)->count())->toBe(0);
    expect($business1->kind_id, Kinds\Business::partnership()->value);
});

it('ensures not to delete the unrelated parts of the business', function () {
    $business1 = $this->application->primaryBusiness();
    $part1 = $this->application->parts()->save(
        Part::factory()->individualPriority1()->make()
    );
    $part1->parent()->associate($business1);
    $part1->child()->associate(Person::factory()->create());
    $part1->save();

    $part2 = $this->application->parts()->save(
        Part::factory()->director()->make()
    );
    $part2->parent()->associate(Business::factory()->create());
    $part2->child()->associate(Person::factory()->create());
    $part2->save();

    expect(Part::where('parent_partable_id', $business1->id)->count())->toBe(1);
    expect($business1->kind_id, Kinds\Business::company()->value);

    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $business1->id,
        ]),
        data: [
            'entityType' => Kinds\Business::trust()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertOk();

    expect(Part::where('parent_partable_id', $business1->id)->count())->toBe(0);
    expect($business1->kind_id, Kinds\Business::trust()->value);
    expect($this->application->parts->first()->id)->toBe($part2->id);
});

it('can update a business without the entity type', function () {
    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $this->application->businesses->first()->id,
        ]),
        data: [
            'industry' => AnzsicDescription::Beekeeping->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertOk();

    expect($this->application->businesses->first()->refresh()->anzsic_code)->toBe(AnzsicDescription::Beekeeping->toCode());
});

it('cannot update the entity type to null', function () {
    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $this->application->businesses->first()->id,
        ]),
        data: [
            'entityType' => null,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertUnprocessable()
        ->assertValidationFields('entityType');

    expect($this->application->businesses->first()->refresh()->kind_id)->not->toBeNull();
});

it('does not remove all parts when the entity type is not provided', function () {
    $this->application = Application::factory()
        ->commercialEntity()
        ->owned($this->actor)
        ->create();

    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $this->application->businesses->first()->id,
        ]),
        data: [],
        headers: $this->authenticateAsActor()
    )
        ->assertOk();

    expect($this->application->primaryBusiness())->childParts->toHaveCount(3);
});

it('updates the loan kind when the primary business kind is updated', function () {
    $this->application = Application::factory()
        ->commercialEntity()
        ->owned($this->actor)
        ->create();

    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $this->application->businesses->first()->id,
        ]),
        data: [
            'entityType' => Kinds\Business::trust()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertOk();

    expect($this->application->businesses->first()->refresh()->kind_id)->toBe(Kinds\Business::trust()->value);
    expect($this->application->loan->kind_id)->toBe(Kinds\Loan::trust()->value);
});

it('does not update the loan kind when a non-primary business kind is updated', function () {
    $this->application = Application::factory()
        ->commercialEntity()
        ->owned($this->actor)
        ->create();

    AddApplicationPart::make($this->application)
        ->add($business = Business::factory()->create())
        ->to($this->application->businesses->first())
        ->as(Kinds\Part::beneficialOwner())
        ->save();

    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $business,
        ]),
        data: [
            'entityType' => Kinds\Business::trust()->value,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertOk();

    expect($business->refresh()->kind_id)->toBe(Kinds\Business::trust()->value);
    expect($this->application->loan->kind_id)->toBe(Kinds\Loan::company()->value);
});

it('accepts current date for abn and gst registration date', function () {
    $today = Date::today();

    patchJson(
        uri: route('api.v2.applications.forms.businesses.update', [
            'application' => $this->application->guid,
            'business' => $this->application->businesses->first()->id,
        ]),
        data: [
            'abnRegistrationDate' => $today,
            'gstRegistrationDate' => $today,
        ],
        headers: $this->authenticateAsActor()
    )
        ->assertOk();
});

it('links a business to a valid organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup(Group::find($this->application->group_id))
        ->create();

    patchJson(route('api.v2.applications.forms.businesses.update', [
        'application' => $this->application->guid,
        'business' => $this->business->id,
    ]), [
        'organisationId' => $organisation->id,
    ], $this->authenticateAsActor())
        ->assertOk();

    expect($this->business->refresh()->organisation_id)->toBe($organisation->id);
});

it('unlinks a business from a CRM organisation', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup(Group::find($this->application->group_id))
        ->create();

    $this->business->update(['organisation_id' => $organisation->id]);

    patchJson(route('api.v2.applications.forms.businesses.update', [
        'application' => $this->application->guid,
        'business' => $this->business->id,
    ]), [
        'organisationId' => null,
    ], $this->authenticateAsActor())
        ->assertOk();

    expect($this->business->refresh()->organisation_id)->toBeNull();
});

it('does not change organisation_id when field is not provided', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup(Group::find($this->application->group_id))
        ->create();

    $this->business->update(['organisation_id' => $organisation->id]);

    patchJson(route('api.v2.applications.forms.businesses.update', [
        'application' => $this->application->guid,
        'business' => $this->business->id,
    ]), [], $this->authenticateAsActor())
        ->assertOk();

    expect($this->business->refresh()->organisation_id)->toBe($organisation->id);
});

it('rejects an organisation from a different broker group', function () {
    $otherGroup = Group::factory()->create();
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($otherGroup)
        ->create();

    patchJson(route('api.v2.applications.forms.businesses.update', [
        'application' => $this->application->guid,
        'business' => $this->business->id,
    ]), [
        'organisationId' => $organisation->id,
    ], $this->authenticateAsActor())
        ->assertUnprocessable()
        ->assertJsonValidationErrors('organisationId');
});

it('rejects a non-existent organisation', function () {
    patchJson(route('api.v2.applications.forms.businesses.update', [
        'application' => $this->application->guid,
        'business' => $this->business->id,
    ]), [
        'organisationId' => 'non-existent-id',
    ], $this->authenticateAsActor())
        ->assertUnprocessable()
        ->assertJsonValidationErrors('organisationId');
});
