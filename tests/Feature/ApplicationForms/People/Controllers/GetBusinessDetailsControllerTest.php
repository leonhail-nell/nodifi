<?php

declare(strict_types=1);

use App\Enums\CommercialLending\AnzsicDescription;
use App\Features\CommercialSoleTrader;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->application->people()->save(
        $this->person = Person::factory()->soleTrader()->create()
    );

    $this->person->primaryBusinessLocation()->associate(
        Address::factory()->create([
            'street_number' => '789',
            'street_name' => 'Business',
            'street_type' => 'Avenue',
            'suburb' => 'Melbourne',
            'state' => 'Victoria',
            'postcode' => '3000',
        ])
    )->save();
});

it('authorises the endpoint', function () {
    Feature::define(CommercialSoleTrader::class, true);

    getJson(
        uri: route('api.v2.applications.forms.people.business-details', [
            'application' => $this->application,
            'person' => $this->person,
        ])
    )->assertUnauthorized();
});

it('prevents access when user cannot access the application', function () {
    Feature::define(CommercialSoleTrader::class, true);

    $unauthorizedUser = User::factory()->active()->create();

    actingAs($unauthorizedUser);

    getJson(
        uri: route('api.v2.applications.forms.people.business-details', [
            'application' => $this->application,
            'person' => $this->person,
        ])
    )->assertForbidden();
});

it('prevents access when CommercialSoleTrader feature is inactive', function () {
    actingAs($this->actor);

    Feature::define(CommercialSoleTrader::class, false);

    getJson(
        uri: route('api.v2.applications.forms.people.business-details', [
            'application' => $this->application,
            'person' => $this->person,
        ])
    )->assertForbidden();
});

it('returns the business details if person set as a sole trader', function () {
    actingAs($this->actor);

    Feature::define(CommercialSoleTrader::class, true);

    getJson(
        uri: route('api.v2.applications.forms.people.business-details', [
            'application' => $this->application,
            'person' => $this->person,
        ])
    )
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json())
                ->abn->toBe('12345678901')
                ->abnRegisteredDate->toBe('2015-05-15')
                ->isGstRegistered->toBeTrue()
                ->gstRegisteredDate->toBe('2018-08-20')
                ->industry->toBe(AnzsicDescription::TextileFinishingAndOtherTextileProductMfg->value)
                ->primaryBusinessAddress->streetNumber->toBe('789')
                ->primaryBusinessAddress->streetName->toBe('Business')
                ->primaryBusinessAddress->streetType->toBe('Avenue')
                ->primaryBusinessAddress->suburb->toBe('Melbourne')
                ->primaryBusinessAddress->state->toBe('Victoria')
                ->primaryBusinessAddress->postcode->toBe('3000');
        });
});

it('throws an exception if person is not a sole trader', function () {
    Feature::define(CommercialSoleTrader::class, true);

    actingAs($this->actor);

    $this->person->update([
        'is_sole_trader' => false,
    ]);

    getJson(
        uri: route('api.v2.applications.forms.people.business-details', [
            'application' => $this->application,
            'person' => $this->person,
        ])
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors('person');
});
