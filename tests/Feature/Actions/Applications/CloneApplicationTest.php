<?php

declare(strict_types=1);

use App\Actions\Applications\CloneApplication;
use App\Enums\Leads\Source;
use App\Enums\LenderSlug;
use App\Events\Application\Cloned;
use App\Models\Application\Application;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('clones an application', function () {
    Event::fake();

    $user = $this->resolveActor('admin');

    $application = $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

    $clone = app(CloneApplication::class)->__invoke(
        sourceApplication: $application,
        user: $user,
    );

    expect($clone)->toBeInstanceOf(Application::class);

    expect($clone->lead)
        ->not->toBeNull()
        ->source->toBe(Source::ClonedDeal);

    Event::assertDispatched(Cloned::class, fn (Cloned $event) => expect($event)
        ->eventName->toBe('run.clone')
        ->application->is($application)->toBeTrue()
        ->clonedApp->is($clone)->toBeTrue()
        ->user->is($user)->toBeTrue()
    );
});
