<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Events\Services\TriggeredService;
use App\Nodifi\Lenders\NowFinance\SubmitApplication;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\FactoryHelpers;
use Tests\Fakes\Nodifi\Lenders\SubmitApplication as FakeSubmitApplication;
use Tests\TenantedTestCase;

class LenderSubmitServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_run_lender_submit_with_schema_assertion()
    {
        Date::setTestNow('2023-01-05');

        Event::fake(TriggeredService::class);

        $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
            return new FakeSubmitApplication($parameters['application'], $parameters['lenderSlug']);
        });

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'with-loan-selected-lender-now-finance',
        ])->create();

        $this
            ->postJson(route('run-service', 'lender-submit'), [
                'data' => [
                    'application' => $application->guid,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk()
        ->assertJsonSchema('schemas/services/lender-submit.json');
    }
}
