<?php

declare(strict_types=1);

use App\Enablement\ApplicationValidation\Enums\Location;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Services;
use App\Nodifi\Support\Specifications\Specification;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns messages', function () {
    actingAs($actor = test()->resolveActor('user'));

    $application = Application::factory()
        ->withLoan([
            'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        ])
        ->owned($actor)
        ->create();

    app(Services\Specification::class)
        ->fake()
        ->alwaysFail()
        ->withMessages(
            new SpecificationMessage(Specification::class, 'Test Specification', 'This is the message.'),
            new SpecificationMessage(Specification::class, 'Test Specification 2', 'This is the second message.'),
            new SpecificationMessage(Specification::class, 'Test Specification 3', 'This is the third message.'),
            new SpecificationMessage(Specification::class, 'Test Specification 4', 'This is the fourth message.'),
        );

    getJson(route('api.v2.applications.enablement.direct-integrations.validation', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->application->validationIssues->toBe(4)
            ->application->locations->toHaveCount(1)
            ->application->locations->{0}->location->toBe(Location::Other->value)
            ->application->locations->{0}->sections->toHaveCount(1)
            ->application->locations->{0}->sections->{0}->messages->toHaveCount(4)
            ->application->locations->{0}->sections->{0}->messages->{0}->name->toBe('Test Specification')
            ->application->locations->{0}->sections->{0}->messages->{1}->name->toBe('Test Specification 2')
            ->application->locations->{0}->sections->{0}->messages->{2}->name->toBe('Test Specification 3')
            ->application->locations->{0}->sections->{0}->messages->{3}->name->toBe('Test Specification 4')
        );
});

it('returns no messages if a validator was not found', function () {
    actingAs($actor = test()->resolveActor('user'));

    $application = Application::factory()
        ->withLoan([
            'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Other)->id,
        ])
        ->owned($actor)
        ->consumerIndividual()
        ->create();

    getJson(route('api.v2.applications.enablement.direct-integrations.validation', [
        'application' => $application->guid,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('application');
});

it('returns the applicant compliance data', function () {
    actingAs($actor = test()->resolveActor('user'));

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($actor)
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
    ]);

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    getJson(route('api.v2.applications.enablement.direct-integrations.validation', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->compliance->individuals->toHaveCount(1)
            ->compliance->individuals->{0}->id->toBe($application->primaryApplicant()->id)
        );
});

it('returns the applicant and nbs compliance data', function () {
    actingAs($actor = test()->resolveActor('user'));

    $application = Application::factory()
        ->consumerIndividualNbs()
        ->owned($actor)
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
    ]);

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    getJson(route('api.v2.applications.enablement.direct-integrations.validation', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->compliance->individuals->toHaveCount(2)
            ->compliance->individuals->{0}->id->toBe($application->primaryApplicant()->id)
            ->compliance->individuals->{1}->id->toBe($application->secondaryPerson()->id)
        );
});

it('returns no validation issues if the lender has no validations', function () {
    actingAs($actor = test()->resolveActor('user'));

    config(['direct-integrations.supported_lenders' => [
        LenderSlug::Westpac->value => [
            LenderFeature::ConsumerSecured,
        ],
    ]]);

    $application = Application::factory()
        ->consumerIndividualNbs()
        ->owned($actor)
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Westpac)->id,
    ]);

    getJson(route('api.v2.applications.enablement.direct-integrations.validation', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())
            ->application->validationIssues->toBe(0)
            ->application->locations->toHaveCount(0)
        );
});
