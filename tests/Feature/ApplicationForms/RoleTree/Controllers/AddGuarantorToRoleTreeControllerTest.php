<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Controllers\AddGuarantorToRoleTreeController;
use App\ApplicationForms\RoleTree\Controllers\AddSpvToRoleTreeController;
use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);
});

describe(AddGuarantorToRoleTreeController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        postJson(
            uri: route('api.v2.applications.forms.role-tree.guarantor.business.store', [
                'application' => $this->application,
            ]),
            data: [
                'selectExisting' => false,
                'kindId' => Kinds\Business::trust(),
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('adds a guarantor as a new business', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        postJson(
            uri: route('api.v2.applications.forms.role-tree.guarantor.business.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'selectExisting' => false,
                'kindId' => Kinds\Business::trust()->value,
                'trustType' => TrustType::TrustOther->value,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($this->application->loan->childParts)->toHaveCount(1);

        expect($this->application->loan->childParts->first())
            ->kind_type->toBe(Kinds\Part::guarantor());

        expect($this->application->loan->childParts->first()->child)
            ->kind_type->toBe(Kinds\Business::trust());

        Event::assertDispatched(
            fn (BusinessAddedToRoleTree $event) => $event->business->kind_id === Kinds\Business::trust()->value
        );
    });

    it('adds a guarantor as an existing business', function () {
        Event::fake(BusinessAddedToRoleTree::class);

        $this->application->businesses()->save($business = Business::factory()->withAddress()->create());

        postJson(
            uri: route('api.v2.applications.forms.role-tree.guarantor.business.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'selectExisting' => true,
                'businessId' => $business->id,
                'kindId' => Kinds\Business::company()->value,
                'purpose' => 'What is my purpose?',
                'abn' => '19619419028',
                'acn' => '619419028',
                'legalEntityName' => 'My Business Name',
                'businessName' => 'My Business',
                'industry' => AnzsicDescription::FruitAndVegetableProcessing->value,
                'website' => 'https://foo.bar',
                'abnRegistrationDate' => Date::today()->subYears(3)->addHour()->format('Y-m-d H:i:s'),
                'gstRegistrationDate' => Date::today()->subYears(3)->addHour()->format('Y-m-d H:i:s'),
                'businessNotes' => 'Fee fi fo fum blah blah...',
                'address' => [
                    'streetNumber' => '1',
                    'streetName' => 'Foo',
                    'streetType' => 'Road',
                    'suburb' => 'Fake Suburb',
                    'postcode' => '5000',
                    'state' => State::southAustralia()->value,
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($business->addresses)->toHaveCount(1);
        expect($this->application->loan->childParts)->toHaveCount(1);

        expect($this->application->loan->childParts->first())
            ->kind_type->toBe(Kinds\Part::guarantor())
            ->metadata->purpose->toBe('What is my purpose?');

        expect($this->application->loan->childParts->first()->child)
            ->id->toBe($business->id)
            ->kind_type->toBe(Kinds\Business::company())
            ->abn_number->toBe('19619419028')
            ->acn_number->toBe('619419028')
            ->business_legal_name->toBe('My Business Name')
            ->registered_business_name->toBe('My Business')
            ->anzsic_code->toBe(AnzsicDescription::FruitAndVegetableProcessing->toCode())
            ->website->toBe('https://foo.bar')
            ->date_registered_abn->timestamp->toBe(Date::today()->subYears(3)->timestamp)
            ->date_registered_gst->timestamp->toBe(Date::today()->subYears(3)->timestamp)
            ->notes->toBe('Fee fi fo fum blah blah...');

        expect($business->addresses)->toHaveCount(1);
        expect($business->addresses->first())
            ->street_number->toBe('1')
            ->street_name->toBe('Foo')
            ->street_type->toBe('Road')
            ->suburb->toBe('Fake Suburb')
            ->postcode->toBe('5000')
            ->state->toBe(State::southAustralia()->value)
            ->country->toBe(Country::australia()->value);

        Event::assertDispatched(
            fn (BusinessAddedToRoleTree $event) => $event->business->is($business)
        );
    });

    it('adds a guarantor with a null purpose', function () {
        $this->application->businesses()->save($business = Business::factory()->withAddress()->create());

        postJson(
            uri: route('api.v2.applications.forms.role-tree.guarantor.business.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'selectExisting' => true,
                'businessId' => $business->id,
                'purpose' => null,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertCreated();

        expect($this->application->loan->childParts->first())
            ->kind_type->toBe(Kinds\Part::guarantor())
            ->metadata->purpose->toBe('');
    });

    it('fails with validation errors', function () {
        postJson(
            uri: route('api.v2.applications.forms.role-tree.guarantor.business.store', [
                'application' => $this->application->guid,
            ]),
            data: [
                'selectExisting' => true,
                'kindId' => Kinds\Person::individual()->value,
                'purpose' => 123,
                'abn' => '19619419028',
                'acn' => '619419028',
                'legalEntityName' => 'My Business Name',
                'businessName' => 'My Business',
                'industry' => 'bleh',
                'website' => 'https://foo.bar',
                'abnRegistrationDate' => Date::today()->addYears(3),
                'gstRegistrationDate' => Date::today()->addYears(3),
                'notes' => 'Fee fi fo fum blah blah...',
                'address' => [
                    'streetNumber' => '1',
                    'streetName' => 'Foo',
                    'streetType' => 'Road',
                    'suburb' => 'Fake Suburb',
                    'postcode' => '5000',
                    'state' => 'foo',
                ],
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'businessId',
                'kindId',
                'purpose',
                'industry',
                'abnRegistrationDate',
                'gstRegistrationDate',
                'address.state'
            );
    });
});
