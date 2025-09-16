<?php

declare(strict_types=1);

use App\Enablement\ApplicationValidation\Enums\Location;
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
