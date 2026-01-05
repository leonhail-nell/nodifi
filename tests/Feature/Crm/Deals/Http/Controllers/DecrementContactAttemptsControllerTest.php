<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    actingAs($this->broker);
});

it('can decrement contact attempts', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->withIndividualLead([
            'contact_attempts' => 1,
        ])
        ->create();

    $lead = $application->leadOrFail();

    expect($lead->contact_attempts)->toBe(1);

    postJson(
        uri: route('api.v2.deals.contact-attempts.decrement', [
            'application' => $application->guid,
        ]),
    )->assertNoContent();

    expect($lead->refresh()->contact_attempts)->toBe(0);
});

it('cannot decrement past min number of contact attempts', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->withIndividualLead([
            'contact_attempts' => 0,
        ])
        ->create();

    $lead = $application->leadOrFail();

    expect($lead->contact_attempts)->toBe(0);

    postJson(
        uri: route('api.v2.deals.contact-attempts.decrement', [
            'application' => $application->guid,
        ]),
    )->assertNoContent();

    expect($lead->refresh()->contact_attempts)->toBe(0);
});

it('does nothing if the lead does not exist', function () {
    $application = Application::factory()
        ->owned($this->broker)
        ->create();

    postJson(
        uri: route('api.v2.deals.contact-attempts.increment', [
            'application' => $application->guid,
        ]),
    )->assertNoContent();
});
