<?php

declare(strict_types=1);

use App\Actions\Applications\CloneApplication;
use App\Enums\LenderSlug;
use App\Events\Application\Cloned;
use App\Models\Application\Application;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('clones an application', function () {
    Event::fake();
    Auth::login($this->resolveActor('admin'));

    $application = $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

    $clone = CloneApplication::make()->__invoke($application);

    expect($clone)->toBeInstanceOf(Application::class);

    Event::assertDispatched(Cloned::class, fn (Cloned $e) => $e->eventName === 'run.clone'
            && $e->application->is($application)
            && $e->clonedApp->is($clone)
    );
});
