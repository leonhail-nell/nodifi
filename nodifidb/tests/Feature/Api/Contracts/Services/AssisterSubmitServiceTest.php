<?php

namespace Tests\Feature\Api\Contracts\Services;

use App\Events\Services\TriggeredService;
use App\Http\Controllers\SalesforceDataController;
use App\Nodifi\Services\MappingService;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\FactoryHelpers;
use Tests\Fakes\Nodifi\Salesforce\FakeMappingService;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

class AssisterSubmitServiceTest extends TenantedTestCase
{
    /** @test */
    public function it_can_submit_an_application_to_an_assister_with_schema_assertion()
    {
        $this->app->bind(MappingService::class, fn ($app, $data) => new FakeMappingService($data));
        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        Event::fake(TriggeredService::class);

        $application = FactoryHelpers::factory('applications')->states([
            'with-flowStatuses',
            'consumer-individual',
        ])->create();

        $this
            ->postJson(route('run-service', 'assister-submit'), [
                'data' => [
                    'application' => $application->guid,
                    'flow' => $application->flowStatuses->first()->flow->slug,
                ],
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonSchema('schemas/services/assister-submit.json');
    }
}
