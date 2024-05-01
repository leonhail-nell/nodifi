<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Businesses\Controllers;

use App\ApplicationForms\Businesses\Controllers\UpdateBusinessController;
use App\ApplicationForms\Data\Responses\BusinessData;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\State;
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
        Business::factory()
            ->primaryCompanyBusiness()
            ->withAddress()
            ->create()
    );
});

describe(UpdateBusinessController::class, function () {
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
            ->kind_type->toBe(Kinds\Business::company())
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
            ->assertBadRequest()
            ->assertValidationFields(
                'industry',
                'address.postcode',
                'address.state',
                'abnRegistrationDate',
                'gstRegistrationDate'
            );
    });

    it('cannot update the entity type', function () {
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
        )->toBe(Kinds\Business::company());
    });
});
