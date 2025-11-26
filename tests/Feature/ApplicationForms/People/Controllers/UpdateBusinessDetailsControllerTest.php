<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\BusinessDetailsData;
use App\ApplicationForms\People\Data\Responses\PersonData;
use App\Enums\CommercialLending\AnzsicCode;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Features\CommercialSoleTrader;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Date;
use Laravel\Pennant\Feature;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Date::setTestNow('2024-01-15');

    $this->actor = $this->resolveActor('admin');

    Feature::define(CommercialSoleTrader::class, true);

    $this->application = Application::factory()->create([
        'guid' => 'test-application-guid',
        'owner_user_id' => $this->actor->id,
    ]);

    $this->person = Person::factory()->for($this->application)->create([
        'is_sole_trader' => true,
        'abn' => '12345678901',
        'abn_registration_date' => Date::create(2015, 5, 15),
        'gst_registration_date' => Date::create(2018, 8, 20),
        'anzsic_code' => AnzsicCode::Code1334,
    ]);
});

describe('the update business details controller endpoint', function () {
    it('authenticates the endpoint', function () {
        patchJson(route('api.v2.applications.forms.people.business-details.update', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))
            ->assertUnauthorized();
    });

    it('requires CommercialSoleTrader feature flag', function () {
        Feature::define(CommercialSoleTrader::class, false);

        actingAs($this->actor);

        patchJson(route('api.v2.applications.forms.people.business-details.update', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]), [
            'abn' => '98765432109',
        ])
            ->assertForbidden();
    });

    it('fails when the person id is invalid', function () {
        actingAs($this->actor);

        patchJson(route('api.v2.applications.forms.people.business-details.update', [
            'application' => $this->application->guid,
            'person' => 'not-an-id',
        ]), [])
            ->assertNotFound();
    });

    it('updates business details and returns the updated person', function () {
        actingAs($this->actor);

        patchJson(route('api.v2.applications.forms.people.business-details.update', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]), [
            'abn' => '98765432109',
            'abnRegistrationDate' => '2020-01-01',
            'gstRegistrationDate' => '2021-06-15',
            'anzsicCode' => AnzsicDescription::Beekeeping->value,
        ])
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(BusinessDetailsData::class)
                ->and($response->json())
                    ->abn->toBe('98765432109')
                    ->abnRegisteredDate->toBe('2020-01-01')
                    ->gstRegisteredDate->toBe('2021-06-15')
                    ->industry->toBe(AnzsicDescription::Beekeeping->value)
                ->and($this->person->fresh())
                    ->abn->toBe('98765432109')
                    ->abn_registration_date->format('Y-m-d')->toBe('2020-01-01')
                    ->gst_registration_date->format('Y-m-d')->toBe('2021-06-15')
                    ->anzsic_code->toBe(AnzsicCode::Code0193);
            });
    });

    it('updates primary business location address', function () {
        actingAs($this->actor);

        patchJson(route('api.v2.applications.forms.people.business-details.update', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]), [
            'address' => [
                'streetNumber' => '123',
                'streetName' => 'Main',
                'streetType' => 'Street',
                'suburb' => 'Melbourne',
                'postcode' => '3000',
                'state' => 'Victoria',
            ],
        ])
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(BusinessDetailsData::class)
                ->and($response->json())
                    ->primaryBusinessAddress->streetNumber->toBe('123')
                    ->primaryBusinessAddress->streetName->toBe('Main')
                    ->primaryBusinessAddress->streetType->toBe('Street')
                    ->primaryBusinessAddress->suburb->toBe('Melbourne')
                    ->primaryBusinessAddress->postcode->toBe('3000')
                    ->primaryBusinessAddress->state->toBe('Victoria')
                ->and($this->person->fresh()->primaryBusinessLocation)
                    ->street_number->toBe('123')
                    ->street_name->toBe('Main')
                    ->street_type->toBe('Street')
                    ->suburb->toBe('Melbourne')
                    ->postcode->toBe('3000')
                    ->state->toBe('Victoria');
            });
    });

    it('validates ABN length', function () {
        actingAs($this->actor);

        patchJson(route('api.v2.applications.forms.people.business-details.update', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]), [
            'abn' => '123', // Too short
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['abn']);
    });

    it('validates date format', function () {
        actingAs($this->actor);

        patchJson(route('api.v2.applications.forms.people.business-details.update', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]), [
            'abnRegistrationDate' => 'not-a-date',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['abnRegistrationDate']);
    });

    it('validates that dates are not in the future', function () {
        actingAs($this->actor);

        patchJson(route('api.v2.applications.forms.people.business-details.update', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]), [
            'abnRegistrationDate' => '2099-01-01',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['abnRegistrationDate']);
    });

    it('rejects update when person is not a sole trader', function () {
        actingAs($this->actor);

        $nonSoleTrader = Person::factory()->create([
            'application_id' => $this->application->id,
            'is_sole_trader' => false,
        ]);

        patchJson(route('api.v2.applications.forms.people.business-details.update', [
            'application' => $this->application->guid,
            'person' => $nonSoleTrader->id,
        ]), [
            'abn' => '98765432109',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['person']);
    });
});
