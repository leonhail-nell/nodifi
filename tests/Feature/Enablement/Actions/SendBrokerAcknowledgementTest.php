<?php

declare(strict_types=1);

use App\Documents\Jobs\CreateBrokerAcknowledgement;
use App\Documents\Jobs\SendBrokerAcknowledgementNotification;
use App\Enablement\Actions\SendBrokerAcknowledgement;
use App\Enablement\Exceptions\BrokerAcknowledgementException;
use App\Enums\BrokerAcknowledgementStatus;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Queue;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()->consumerIndividualNbs()->create([
        'owner_user_id' => $this->resolveActor('user')->id,
    ]);

    $this->person = $this->application->people->first();

    $this->action = app(SendBrokerAcknowledgement::class);
});

describe(SendBrokerAcknowledgement::class, function () {
    it('throws an error if the recipient does not belong to the application', function () {
        $this->action->__invoke(Person::factory()->create());
    })->throws(BrokerAcknowledgementException::class);

    it('throws an error if the recipient has insufficient contact details', function () {
        $this->person->update([
            'email' => null,
        ]);

        $this->action->__invoke($this->person->refresh());
    })->throws(BrokerAcknowledgementException::class);

    it('throws an Exception if it can not create a new broker acknowledgement', function () {
        $this->action->__invoke($this->person);
    })->throws(RuntimeException::class);

    it('will create a new broker acknowledgement', function () {
        Queue::fake();

        expect($this->person->brokerAcknowledgement)->toBeNull();

        expect(
            $newBrokerAcknowledgement = $this->action->__invoke($this->person)
        )->not->toBeNull();

        Queue::assertPushed(function (CreateBrokerAcknowledgement $job): bool {
            expect($job->person->id)
                ->toBe($this->person->id);

            return true;
        });
        Queue::assertPushed(function (SendBrokerAcknowledgementNotification $job) use ($newBrokerAcknowledgement): bool {
            expect($job->brokerAcknowledgement->refresh())
                ->id->toBe($newBrokerAcknowledgement->id)
                ->status->toBe(BrokerAcknowledgementStatus::Current);

            return true;
        });
    });

    it('will not create a new broker acknowledgement if the user details have not changed and one exists', function () {
        Queue::fake();

        $existingAcknowledgement = $this->person->brokerAcknowledgements()->create([
            'application_id' => $this->application->id,
            'first_name' => $this->person->first_name,
            'last_name' => $this->person->last_name,
            'email' => $this->person->email,
            'phone' => $this->person->mobile_phone,
        ]);

        expect(
            $this->action->__invoke($this->person)
        )->id->toBe($existingAcknowledgement->id);

        expect($existingAcknowledgement->fresh())->status->toBe(BrokerAcknowledgementStatus::Current);

        Queue::assertNotPushed(CreateBrokerAcknowledgement::class);
        Queue::assertPushed(function (SendBrokerAcknowledgementNotification $job) use ($existingAcknowledgement): bool {
            expect($job->brokerAcknowledgement->refresh())
                ->id->toBe($existingAcknowledgement->id)
                ->status->toBe(BrokerAcknowledgementStatus::Current);

            return true;
        });
    });

    it('will create a new broker acknowledgement if the existing was voided', function () {
        Queue::fake();

        $existingAcknowledgement = $this->person->brokerAcknowledgements()->create([
            'application_id' => $this->application->id,
            'first_name' => $this->person->first_name,
            'last_name' => $this->person->last_name,
            'email' => $this->person->email,
            'phone' => $this->person->mobile_phone,
        ]);

        $this->person->update([
            'email' => 'joe@email.change',
        ]);

        expect(
            $newBrokerAcknowledgement = $this->action->__invoke($this->person)
        )
            ->id->not->toBe($existingAcknowledgement->id)->fresh()
            ->status->toBe(BrokerAcknowledgementStatus::Current);

        expect($existingAcknowledgement->fresh())->status->toBe(BrokerAcknowledgementStatus::Void);

        Queue::assertPushed(function (CreateBrokerAcknowledgement $job): bool {
            expect($job->person->id)
                ->toBe($this->person->id);

            return true;
        });
        Queue::assertPushed(function (SendBrokerAcknowledgementNotification $job) use ($newBrokerAcknowledgement): bool {
            expect($job->brokerAcknowledgement->refresh())
                ->id->toBe($newBrokerAcknowledgement->id)
                ->status->toBe(BrokerAcknowledgementStatus::Current);

            return true;
        });
    });
});
