<?php

declare(strict_types=1);

use App\Events\Services\TriggeredService;
use App\Lenders\Integrations\NowFinance\SubmitApplication;
use App\Models\Application\Application;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\MocksGuzzle;
use Tests\Fakes\Nodifi\Lenders\SubmitApplication as FakeSubmitApplication;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksGuzzle::class,
)->group('Services');

it('can run lender submit with schema assertion', function () {
    $this->mockGuzzle([
        new Response(200),
    ]);

    Carbon::setTestNow('2023-01-05');

    Event::fake(TriggeredService::class);

    $this->app->bind(SubmitApplication::class, function ($app, $parameters) {
        return new FakeSubmitApplication($parameters['application']);
    });

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()
        ->targetAssister()
        ->withCreditOfficer()
        ->withLoanSelectedLenderNowFinance()
        ->create();

    $this
        ->postJson(route('run-service', 'lender-submit'), [
            'data' => [
                'application' => $application->guid,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk()
        ->assertJsonSchema('schemas/services/lender-submit.json');
});
