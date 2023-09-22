<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\SubmitToAssister;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class SubmitToAssisterTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_submits_an_application_to_assister(): void
    {
        $this->app->bind('request', fn () => Request::create('/', 'GET', [])->setUserResolver(fn () => $this->resolveActor('user')));

        $application = Application::factory()->consumerIndividual()->withFlowStatuses()->create();

        $submit = SubmitToAssister::make()->__invoke($application);

        $this->assertInstanceOf(Application::class, $submit);
    }

    /**
     * @test
     */
    public function it_throws_an_exception_if_the_application_has_no_flow_status(): void
    {
        $this->expectException(ApplicationException::class);
        $this->expectExceptionCode(5);

        $application = Application::factory()->consumerIndividual()->create();

        SubmitToAssister::make()->__invoke($application);
    }
}
