<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\SubmitToLender;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class SubmitToLenderTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_submits_and_application_to_lender(): void
    {
        $this->app->bind('request', fn () => Request::create('/', 'GET', [])->setUserResolver(fn () => $this->resolveActor('admin')));

        $application = Application::factory()->withFlowStatuses()->withLoanSelectedLenderNowFinance()->create();

        $submit = SubmitToLender::make()->__invoke($this->app->get('request'), $application);

        $this->assertInstanceOf(Application::class, $submit);
    }
}
