<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers;

use App\ApplicationForms\Enquiry\Data\Responses\CommercialEntityData;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Date::setTestNow('2020-06-25');

    $this->actor = $this->resolveActor('admin');

    $this->application = Application::factory()->withLoan()->create([
        'guid' => 'my-cool-application',
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->businesses()->save(
        $this->primaryBorrower = Business::factory()->primaryCompanyBusiness()->create([
            'id' => 1234,
        ])
    );
});

describe('the update primary borrower controller endpoint', function () {
    it('authenticates the endpoint', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.business.update', [
                'application' => $this->application->guid,
                'business' => $this->primaryBorrower->id,
            ])
        )
            ->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        patchJson(
            uri: route('api.v2.applications.forms.enquiry.business.update', [
                'application' => $this->application->guid,
                'business' => $this->primaryBorrower->id,
            ]),
            headers: $this->authenticateAs($this->resolveActor('user'))
        )
            ->assertForbidden();
    });

    it('fails when the business id is invalid', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.business.update', [
                'application' => $this->application->guid,
                'business' => 'not-an-id',
            ]), [
                'entityType' => BusinessKind::company(),
            ], $this->authenticateAsActor()
        )
            ->assertNotFound();
    });

    it('fails when the entity type is null', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.business.update', [
                'application' => $this->application->guid,
                'business' => $this->primaryBorrower->id,
            ]), [
                'entityType' => null,
            ], $this->authenticateAsActor()
        )
            ->assertBadRequest();
    });

    it('updates a field on the business record and returns the updated record', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.business.update', [
                'application' => $this->application->guid,
                'business' => $this->primaryBorrower->id,
            ]), [
                'legalEntityName' => 'Gilly Industries',
            ], $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(CommercialEntityData::class)
                    ->and($response->json())
                    ->legalEntityName->toBe('Gilly Industries')
                    ->and(Business::latest()->first())
                    ->business_legal_name->toBe('Gilly Industries');
            });
    });

    it('updates a field on the business record to null and returns the updated record', function () {
        patchJson(
            route('api.v2.applications.forms.enquiry.business.update', [
                'application' => $this->application->guid,
                'business' => $this->primaryBorrower->id,
            ]), [
                'legalEntityName' => null,
            ], $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(CommercialEntityData::class)
                    ->and($response->json())
                    ->legalEntityName->toBe('')
                    ->and(Business::latest()->first())
                    ->business_legal_name->toBeNull();
            });
    });

    it('does not update a field on the business record if its not supplied in the request', function () {
        $this->primaryBorrower->update([
            'business_legal_name' => 'Ruben Incorporated',
        ]);

        patchJson(
            uri: route('api.v2.applications.forms.enquiry.business.update', [
                'application' => $this->application->guid,
                'business' => $this->primaryBorrower->id,
            ]),
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(CommercialEntityData::class)
                    ->and($response->json())
                    ->legalEntityName->toBe('Ruben Incorporated')
                    ->and(Business::latest()->first())
                    ->business_legal_name->toBe('Ruben Incorporated');
            });
    });

    it('updates all existing fields on the business record', function () {
        $this->primaryBorrower->addresses()->save(
            $this->address = Address::create()
        );

        patchJson(
            route('api.v2.applications.forms.enquiry.business.update', [
                'application' => $this->application->guid,
                'business' => $this->primaryBorrower->id,
            ]), [
                'entityType' => BusinessKind::company(),
                'industry' => AnzsicDescription::AgedCareResidentialServices->value,
                'abn' => '49109875756',
                'acn' => '000250000',
                'legalEntityName' => 'Gilly Industries',
                'businessName' => 'Ruben Incorporated',
                'website' => 'https://www.google.com',
                'abnRegistrationDate' => '2019-06-25',
                'gstRegistrationDate' => '2019-06-25',
                'businessNotes' => 'Best Company in the world/universe',
                'address' => [
                    'id' => $this->address->id,
                    'streetNumber' => '262',
                    'streetName' => 'Marion',
                    'streetType' => 'Road',
                    'suburb' => 'Netley',
                    'postcode' => '5037',
                    'state' => State::southAustralia(),
                ],
            ], $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(CommercialEntityData::class);

                expect(Business::find($this->primaryBorrower->id))
                    ->kind_id->toBe(BusinessKind::company()->value)
                    ->abn_number->toBe('49109875756')
                    ->acn_number->toBe('000250000')
                    ->anzsic_code->toBe(AnzsicDescription::AgedCareResidentialServices->toCode())
                    ->current_address->id->toBe($this->address->id)
                    ->current_address->fullAddress()->toBe('262 Marion Road, Netley, South Australia, 5037');
            });
    });

    it('can updates all fields to null on the business record except entity type', function () {
        patchJson(route('api.v2.applications.forms.enquiry.business.update', [
            'application' => $this->application->guid,
            'business' => $this->primaryBorrower->id,
        ]), [
            'industry' => null,
            'abn' => null,
            'acn' => null,
            'legalEntityName' => null,
            'businessName' => null,
            'website' => null,
            'abnRegistrationDate' => null,
            'gstRegistrationDate' => null,
            'businessNotes' => null,
            'address' => [
                'streetNumber' => null,
                'streetName' => null,
                'streetType' => null,
                'suburb' => null,
                'postcode' => null,
                'state' => null,
            ],
        ], $this->authenticateAsActor())
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(CommercialEntityData::class);

                expect(Business::find($this->primaryBorrower->id))
                    ->abn_number->toBeNull()
                    ->acn_number->toBeNull()
                    ->current_address->street_number->toBeNull();
            });
    });
});
