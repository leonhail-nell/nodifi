<?php

declare(strict_types=1);

use App\Documents\Jobs\CreateBrokerAcknowledgement;
use App\Documents\Jobs\SendBrokerAcknowledgementNotification;
use App\Enablement\Data\Responses\BrokerAcknowledgementData;
use App\Enablement\Http\Controllers\GenerateBrokerAcknowledgementController;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(GenerateBrokerAcknowledgementController::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->withLoan()->withPrimaryIndividualApplicant()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        $this->person = $this->application->people->first();
    });

    it('authorises the endpoint', function () {
        postJson(route('api.v2.applications.enablement.broker-acknowledgement.recipients.generate', [
            'application' => $this->application->guid,
            'person' => $this->application->primaryApplicant()->id,
        ]))->assertUnauthorized();
    });

    it('will dispatch broker acknowledgement', function () {
        Queue::fake();

        Passport::actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.broker-acknowledgement.recipients.generate', [
            'application' => $this->application->guid,
            'person' => $this->application->primaryApplicant()->id,
        ]))
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)->toHaveDataStructure(BrokerAcknowledgementData::class);

                Queue::assertPushed(function (CreateBrokerAcknowledgement $job): bool {
                    expect($job->person)
                        ->id->toBe($this->person->id)
                        ->brokerAcknowledgement->not->toBeNull();

                    return true;
                });

                Queue::assertPushed(function (SendBrokerAcknowledgementNotification $job): bool {
                    expect($job->brokerAcknowledgement->refresh())
                        ->status->name->toBe('Current');

                    return true;
                });
            });
    });
});
