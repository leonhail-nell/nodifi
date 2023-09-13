<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\CloneApplication;
use App\Enums\LenderSlug;
use App\Events\Application\Cloned;
use App\Models\Application\Application;
use Database\Seeders\Scenarios\IndividualTrusteeWithYellowGoods;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class CloneApplicationTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_clones_an_application(): void
    {
        Event::fake();
        Auth::login($this->resolveActor('admin'));

        $application = $this->seedScenario(IndividualTrusteeWithYellowGoods::class, LenderSlug::Westpac);

        $clone = CloneApplication::make()->__invoke($application);

        $this->assertInstanceOf(Application::class, $clone);
        Event::assertDispatched(Cloned::class, fn (Cloned $e) => $e->eventName === 'run.clone'
                && $e->application->is($application)
                && $e->clonedApp->is($clone)
        );
    }
}
