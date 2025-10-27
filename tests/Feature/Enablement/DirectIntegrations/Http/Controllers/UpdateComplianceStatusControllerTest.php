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
        uri: route('api.v2.applications.enablement.direct-integrations.compliance-status.update', [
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
        ->twice()
        ->withArgs(fn (
            $applicationArg,
            $committerArg,
            $committedArg,
            $termSlugArg,
            $isTermAcceptedArg,
        ) => $applicationArg->is($application)
            && $committerArg->is($actor)
            && $committedArg->is($person)
            && ($termSlugArg === TermSlug::PrivacyManuallySigned || $termSlugArg === TermSlug::PrivacyAndCreditGuideQuoteManuallySigned)
            && ! $isTermAcceptedArg
        );

    actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.direct-integrations.compliance-status.update', [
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
        uri: route('api.v2.applications.enablement.direct-integrations.compliance-status.update', [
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

it('disables both privacy and credit guide commitments when disabling the privacy manual signed status', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->consumerIndividual()
        ->create();

    $person = $application->primaryApplicant();

    app(CommitToTerm::class)->__invoke(
        $application,
        $actor,
        $person,
        TermSlug::PrivacyManuallySigned,
    );

    app(CommitToTerm::class)->__invoke(
        $application,
        $actor,
        $person,
        TermSlug::PrivacyAndCreditGuideQuoteManuallySigned,
    );

    actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.direct-integrations.compliance-status.update', [
            'application' => $application->guid,
        ]),
        data: [
            'personId' => $person->id,
            'term' => ComplianceTerm::Privacy->value,
            'accepted' => false,
        ],
    )->assertNoContent();

    expect($person->refresh()->commitments->filter->hasTerm(TermSlug::PrivacyManuallySigned)->isEmpty())->toBeTrue();
    expect($person->commitments->filter->hasTerm(TermSlug::PrivacyAndCreditGuideQuoteManuallySigned)->isEmpty())->toBeTrue();
});

it('enables both privacy and credit guide when enabling privacy and credit guide', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->consumerIndividual()
        ->create();

    $person = $application->primaryApplicant();

    actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.direct-integrations.compliance-status.update', [
            'application' => $application->guid,
        ]),
        data: [
            'personId' => $person->id,
            'term' => ComplianceTerm::PrivacyAndCreditGuideQuote->value,
            'accepted' => true,
        ],
    )->assertNoContent();

    expect($person->refresh()->commitments->filter->hasTerm(TermSlug::PrivacyManuallySigned)->isEmpty())->toBeFalse();
    expect($person->commitments->filter->hasTerm(TermSlug::PrivacyAndCreditGuideQuoteManuallySigned)->isEmpty())->toBeFalse();
});

it('only commits to privacy when commiting to the privacy terms', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->consumerIndividual()
        ->create();

    $person = $application->primaryApplicant();

    actingAs($actor);

    postJson(
        uri: route('api.v2.applications.enablement.direct-integrations.compliance-status.update', [
            'application' => $application->guid,
        ]),
        data: [
            'personId' => $person->id,
            'term' => ComplianceTerm::Privacy->value,
            'accepted' => true,
        ],
    )->assertNoContent();

    expect($person->refresh()->commitments->filter->hasTerm(TermSlug::PrivacyManuallySigned)->isEmpty())->toBeFalse();
    expect($person->commitments->filter->hasTerm(TermSlug::PrivacyAndCreditGuideQuoteManuallySigned)->isEmpty())->toBeTrue();
});
