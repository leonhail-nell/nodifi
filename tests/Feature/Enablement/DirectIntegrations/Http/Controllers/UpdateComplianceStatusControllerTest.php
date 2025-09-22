<?php

declare(strict_types=1);

use App\Actions\Applications\CommitToTerm;
use App\Enablement\DirectIntegrations\Enums\ComplianceTerm;
use App\Enums\TermSlug;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('commits to a term', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->consumerIndividual()
        ->create();

    $person = $application->primaryApplicant();

    CommitToTerm::shouldBeInvoked()
        ->once()
        ->withArgs(fn (
            $applicationArg,
            $committerArg,
            $committedArg,
            $termSlugArg,
            $isTermAcceptedArg,
        ) => $applicationArg->is($application)
            && $committerArg->is($actor)
            && $committedArg->is($person)
            && $termSlugArg === TermSlug::PrivacyManuallySigned
            && $isTermAcceptedArg
        );

    actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.direct-integrations.update-compliance-status', [
            'application' => $application->guid,
        ]),
        data: [
            'personId' => $person->id,
            'term' => ComplianceTerm::Privacy->value,
            'accepted' => true,
        ],
    )->assertNoContent();
});

it('rejects a term', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->consumerIndividual()
        ->create();

    $person = $application->primaryApplicant();

    CommitToTerm::shouldBeInvoked()
        ->once()
        ->withArgs(fn (
            $applicationArg,
            $committerArg,
            $committedArg,
            $termSlugArg,
            $isTermAcceptedArg,
        ) => $applicationArg->is($application)
            && $committerArg->is($actor)
            && $committedArg->is($person)
            && $termSlugArg === TermSlug::PrivacyManuallySigned
            && ! $isTermAcceptedArg
        );

    actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.direct-integrations.update-compliance-status', [
            'application' => $application->guid,
        ]),
        data: [
            'personId' => $person->id,
            'term' => ComplianceTerm::Privacy->value,
            'accepted' => false,
        ],
    )->assertNoContent();
});

it('fails with a bad request', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->consumerIndividual()
        ->create();

    CommitToTerm::shouldBeInvoked()->never();

    actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.direct-integrations.update-compliance-status', [
            'application' => $application->guid,
        ]),
        data: [
            'personId' => 'foobar',
            'term' => 'foobar',
            'accepted' => 'foobar',
        ],
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'personId',
            'term',
            'accepted',
        ]);
});
