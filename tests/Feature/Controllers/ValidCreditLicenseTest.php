<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\PrivacyDisclosures;

use App\Features\DocumentDataViaMyCRM;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\MyCRM\Requests\GetCreditLicenseRequest;
use App\User;
use Feature;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\OAuth2\GetClientCredentialsTokenRequest;
use Saloon\Laravel\Facades\Saloon;
use Symfony\Component\HttpFoundation\Response;
use Tests\Concerns\MocksForrest;
use Tests\Fakes\Fixtures\ClientCredentialsTokenFixture;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksForrest::class,
)->group('DocumentGeneration', 'DocumentGeneration-PrivacyDisclosure');

beforeEach(fn () => Passport::actingAs($this->resolveActor('admin')));

it('shows the current privacy disclosure for a person', function () {
    $this->mockPartnerLookup('partner_credit_rep', 'PLAN.070543', 'a4F9p00000b7kqQEAQ', 'a489p0000006G8XAAU');

    $this->travelTo('2023-11-22 16:40:00');

    $this
        ->getJson(route('applications.valid-credit-license', [
            createPerson()->application,
        ]))
        ->assertOk();
});

it('handles error if insufficient details', function () {
    $this->travelTo('2023-11-22 16:40:00');

    $this
        ->getJson(route('applications.valid-credit-license', [
            createPerson()->application,
        ]))
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('handles type error with incomplete SF data', function () {
    $this->mockPartnerLookup('incomplete_credit_license', 'LMAF.069697', 'a4F9p00000V2iw9EAB', 'a489p0000004o4fAAA');

    $this
        ->getJson(route('applications.valid-credit-license', [
            createPerson('LMAF.069697')->application,
        ]))
        ->assertStatus(Response::HTTP_BAD_REQUEST);
});

it('throws when no mycrm_id exists', function () {
    Feature::define(DocumentDataViaMyCRM::class, true);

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
    Feature::define(DocumentDataViaMyCRM::class, true);

    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
        GetCreditLicenseRequest::class => MockResponse::fixture('mycrm/nodifi/credit_license'),
    ]);

    $this
        ->getJson(route('applications.valid-credit-license', [
            createPerson()->application,
        ]))
        ->assertOk();
});

it('throws when the mycrm api returns an error', function () {
    Feature::define(DocumentDataViaMyCRM::class, true);

    Saloon::fake([
        GetClientCredentialsTokenRequest::class => new ClientCredentialsTokenFixture('mycrm/nodifi/auth_request'),
        GetCreditLicenseRequest::class => MockResponse::make(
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

    $user->userSetting->update([
        'can_use_document_data_via_mycrm' => false,
    ]);

    /** @var \App\Models\Application\Person */
    $person = Person::factory()->for(Application::factory(['owner_user_id' => $user->id]))->create();

    $person->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->sent()->for($person->application)->make()
    );

    return $person;
}
