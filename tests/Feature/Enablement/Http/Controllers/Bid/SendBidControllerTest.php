<?php

declare(strict_types=1);

use App\Documents\Jobs\SendBidDocumentToSign;
use App\Enablement\Http\Controllers\Bid\SendBidController;
use App\Http\Controllers\SalesforceDataController;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use Laravel\Passport\Passport;
use Tests\Fakes\Nodifi\Salesforce\FakeSalesforceController;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
);

describe(SendBidController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->create();

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('dispatches send bid document event', function () {
        Queue::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor = $this->resolveActor('user'))
            ->create();

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertCreated();

        Queue::assertPushed(SendBidDocumentToSign::class);
    });

    it('returns bad request if no bid exists on application', function () {
        Queue::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor = $this->resolveActor('user'))
            ->create();

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertBadRequest();
    });

    it('returns bad request if no primary bid lender exists on application', function () {
        Queue::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor = $this->resolveActor('user'))
            ->create();

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->alternative()->make([
                'lender_name' => 'Macquarie',
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertBadRequest();
    });

    it('returns bad request if no alternative bid lender exists on application', function () {
        Queue::fake();

        $this->app->bind(SalesforceDataController::class, fn () => new FakeSalesforceController(true));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor = $this->resolveActor('user'))
            ->create();

        $bid = $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
            ])
        );

        $bid->bidLenders()->save(
            BidLender::factory()->make([
                'lender_name' => 'Plenti',
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.send', [
            'application' => $application->guid,
        ]))
            ->assertBadRequest();
    });
});
