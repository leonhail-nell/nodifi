<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\PrivacyDisclosures;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\MyCRM\Requests\Brokers\GetBrokerLicenseRequest;
use App\User;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Symfony\Component\HttpFoundation\Response;
use Tests\Concerns\MocksForrest;
use Tests\MyCrmFixture;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class,
)->group('DocumentGeneration', 'DocumentGeneration-PrivacyDisclosure');

beforeEach(fn () => Passport::actingAs($this->resolveActor('admin')));

it('handles error if insufficient details', function () {
    $this->travelTo('2023-11-22 16:40:00');

    $this
        ->getJson(route('applications.valid-credit-license', [
            createPerson()->application,
        ]))
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('throws when no mycrm_id exists', function () {
    $person = tap(createPerson(), function (Person $person) {
        $person->update([
            'mycrm_id' => null,
        ]);
    });

    $this
        ->getJson(route('applications.valid-credit-license', [
            $person->application,
        ]))
        ->assertBadRequest();
});

it('handles checking for a valid credit license in mycrm', function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
    ]);

    $this
        ->getJson(route('applications.valid-credit-license', [
            createPerson()->application,
        ]))
        ->assertOk();
});

it('throws when the mycrm api returns an error', function () {
    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new MyCrmFixture('mycrm/nodifi/auth_request'),
        GetBrokerLicenseRequest::class => MockResponse::make(
            status: 500
        ),
    ]);

    $this
        ->getJson(route('applications.valid-credit-license', [
            createPerson()->application,
        ]))
        ->assertBadRequest();
});

function createPerson(string $username = 'PLAN.070543')
{
    $user = User::factory()->create([
        'username' => $username,
        'mycrm_id' => '1234567890',
    ]);

    /** @var \App\Models\Application\Person */
    $person = Person::factory()->for(Application::factory(['owner_user_id' => $user->id]))->create();

    $person->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->sent()->for($person->application)->make()
    );

    return $person;
}
