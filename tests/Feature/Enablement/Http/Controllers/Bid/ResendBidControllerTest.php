<?php

declare(strict_types=1);

use App\Box\Box;
use App\Enablement\Http\Controllers\Bid\ResendBidController;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
);

describe(ResendBidController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()
            ->consumerIndividual()
            ->owned($this->resolveActor('user'))
            ->create();

        postJson(route('api.v2.applications.enablement.bid.resend', [
            'application' => $application->guid,
        ]))
            ->assertUnauthorized();
    });

    it('dispatches resend bid document job', function () {
        Date::setTestNow('2025-12-03');

        $actor = $this->resolveActor('user');

        $group = tap(Group::factory()->create([
            'abn' => '22233445566',
            'email' => 'bobs@finance.com',
            'address' => '12 Lightsview',
            'suburb' => 'Lightsview',
            'state' => 'SA',
            'postcode' => '5070',
        ]), fn (Group $group) => $group->users()->attach($actor));

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create([
                'group_id' => $group->id,
            ]);

        $application->loan()->update([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Morris->value)->value('id'),
            'actual_monthly_payments' => 1234,
        ]);

        $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
                'document_id' => 'test-document-id',
                'file_url' => 'https://example.com/bid-document.pdf',
                'document_sent_at' => Date::now()->subMinutes(10),
            ])
        );

        $this->mock(Box::class, function (MockInterface $mock) {
            $mock
                ->shouldReceive('resendSignRequest')->withSomeOfArgs(
                    'test-document-id'
                )
                ->once()
                ->andReturn(['new-test-document-id']);
        });

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.resend', [
            'application' => $application->guid,
        ]))
            ->assertCreated();

        expect($application->refresh()->bid->document_sent_at)->toEqual(Date::now());
    });

    it('throws validation exception when bid document id is missing', function () {
        $actor = $this->resolveActor('user');

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        // Create a bid without a document_id
        $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
                'document_id' => null,
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.resend', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['application' => 'Unable to upload the document to Box.']);
    });

    it('throws validation exception when no bid exists', function () {
        $actor = $this->resolveActor('user');

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.resend', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['application' => 'Unable to upload the document to Box.']);
    });

    it('throws validation exception when resending too soon', function () {
        Date::setTestNow('2025-12-03');

        $actor = $this->resolveActor('user');

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
                'document_id' => 'test-document-id',
                'document_sent_at' => Date::now(),
            ])
        );

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.resend', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['application' => 'You can only resend the bid document once every 10 minutes.']);
    });

    it('throws validation exception when resend sign request fails', function () {
        Date::setTestNow('2025-12-03');

        $actor = $this->resolveActor('user');

        $application = Application::factory()
            ->consumerIndividual()
            ->owned($actor)
            ->create();

        $application->bid()->save(
            Bid::factory()->make()->forceFill([
                'application_id' => $application->id,
                'document_id' => 'test-document-id',
                'document_sent_at' => Date::now()->subMinutes(10),
            ])
        );

        $this->mock(Box::class, function (MockInterface $mock) {
            $mock
                ->shouldReceive('resendSignRequest')->withSomeOfArgs(
                    'test-document-id'
                )
                ->once()
                ->andReturnNull();
        });

        Passport::actingAs($actor);

        postJson(route('api.v2.applications.enablement.bid.resend', [
            'application' => $application->guid,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['application' => 'Unable to resend the bid document to the recipient.']);
    });
});
