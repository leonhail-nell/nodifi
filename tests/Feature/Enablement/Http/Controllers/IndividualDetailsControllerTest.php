<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\BrokerAcknowledgement;
use App\Models\Application\PrivacyDisclosure;
use Laravel\Passport\Passport;
use Symfony\Component\HttpFoundation\Response;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('displays the individual details of application', function () {
    Passport::actingAs($this->resolveActor('admin'));
    $application = Application::factory()->consumerIndividual()->create();

    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))->assertOk();
});

it('displays the correct status when the privacy disclosure and credit guide has been sent', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->make([
            'sent_at' => '2023-08-07 16:40:00',
        ])
    );

    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            $jsonResponse = $response->json();

            expect($jsonResponse[0])
                ->privacyStatementStatus->toBe('Sent')
                ->creditGuideStatus->toBe('Sent');
        });
});

it('displays the correct status when the privacy disclosure and credit guide has been signed', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->make([
            'signed_at' => '2023-08-07 16:40:00',
        ])
    );

    Passport::actingAs($this->resolveActor('admin'));
    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertStatus(Response::HTTP_OK)
        ->tap(function ($response) {
            $jsonResponse = $response->json();

            expect($jsonResponse[0])
                ->privacyStatementStatus->toBe('Signed')
                ->creditGuideStatus->toBe('Signed');
        });
});

it('displays the correct status when the privacy disclosure and credit guide has been expired', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->make([
            'expires_at' => '2023-08-07',
        ])
    );

    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            $jsonResponse = $response->json();
            expect($jsonResponse[0])
                ->privacyStatementStatus->toBe('Expired');
        });
});

it('displays the correct status when the privacy disclosure and credit guide has been void', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->make([
            'status' => 'Void',
        ])
    );

    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            $jsonResponse = $response->json();
            expect($jsonResponse[0])
                ->privacyStatementStatus->toBe('Void');
        });
});

it('displays the correct status when fact-find has been sent', function () {
    $actor = $this->resolveActor('user');
    $application = Application::factory()->consumerIndividual()->create();
    $application->people()->first()->update([
        'email' => $actor->email,
    ]);
    $application->users()->attach($actor->id);

    Passport::actingAs($this->resolveActor('admin'));
    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertStatus(Response::HTTP_OK)
        ->tap(function ($response) {
            $jsonResponse = $response->json();

            expect($jsonResponse[0])
                ->factFindStatus->toBe('Sent');
        });
});

it('shows credit guide if the application is consumer', function () {
    $application = Application::factory()->consumerIndividual()->create();

    Passport::actingAs($this->resolveActor('admin'));
    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertStatus(Response::HTTP_OK)
        ->tap(function ($response) {
            $jsonResponse = $response->json();
            expect($jsonResponse[0])
                ->privacyStatementStatus->toBe('Not Signed')
                ->creditGuideStatus->toBe('Not Signed');
        });
});

it('hides credit guide if the application is commercial', function () {
    $application = Application::factory()->commercialIndividual()->create();

    Passport::actingAs($this->resolveActor('admin'));
    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertStatus(Response::HTTP_OK)
        ->tap(function ($response) {
            $jsonResponse = $response->json();
            expect($jsonResponse[0])
                ->privacyStatementStatus->toBe('Not Signed')
                ->creditGuideStatus->toBe(null);
        });
});

it('returns empty array if no people assigned to application', function () {
    $application = Application::factory()->withLoan()->create();

    Passport::actingAs($this->resolveActor('admin'));
    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertStatus(Response::HTTP_OK)
        ->assertJsonIsArray();
});

it('displays the correct status when the broker acknowledgement has been sent', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->brokerAcknowledgements()->save(
        BrokerAcknowledgement::factory()->current()->make([
            'sent_at' => '2023-08-07 16:40:00',
        ])
    );

    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            $jsonResponse = $response->json();
            expect($jsonResponse[0])
                ->brokerAcknowledgementStatus->toBe('Sent');
        });
});

it('displays the correct status when the broker acknowledgement has been signed', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->brokerAcknowledgements()->save(
        BrokerAcknowledgement::factory()->current()->make([
            'signed_at' => '2023-08-07 16:40:00',
        ])
    );

    Passport::actingAs($this->resolveActor('admin'));
    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertStatus(Response::HTTP_OK)
        ->tap(function ($response) {
            $jsonResponse = $response->json();

            expect($jsonResponse[0])
                ->brokerAcknowledgementStatus->toBe('Signed');
        });
});

it('displays the correct status when the broker acknowledgement has been expired', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->brokerAcknowledgements()->save(
        BrokerAcknowledgement::factory()->current()->make([
            'expires_at' => '2023-08-07',
        ])
    );

    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            $jsonResponse = $response->json();
            expect($jsonResponse[0])
                ->brokerAcknowledgementStatus->toBe('Expired');
        });
});

it('displays the correct status when the broker acknowledgement has been void', function () {
    Passport::actingAs($this->resolveActor('admin'));

    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->brokerAcknowledgements()->save(
        BrokerAcknowledgement::factory()->current()->make([
            'status' => 'Void',
        ])
    );

    getJson(route('api.v2.applications.enablement.individual-details', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function ($response) {
            $jsonResponse = $response->json();
            expect($jsonResponse[0])
                ->brokerAcknowledgementStatus->toBe('Void');
        });
});
