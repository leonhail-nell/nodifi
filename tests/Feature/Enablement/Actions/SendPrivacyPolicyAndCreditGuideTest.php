<?php

declare(strict_types=1);

use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Documents\Jobs\SendPrivacyAndCreditGuideNotification;
use App\Enablement\Actions\SendPrivacyPolicyAndCreditGuide;
use App\Enablement\Exceptions\PrivacyPolicyAndCreditGuideException;
use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Queue;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()->consumerIndividualNbs()->create([
        'owner_user_id' => $this->resolveActor('user')->id,
    ]);

    $this->person = $this->application->people->first();

    $this->action = app(SendPrivacyPolicyAndCreditGuide::class);
});

describe(SendPrivacyPolicyAndCreditGuide::class, function () {
    it('throws an error if the recipient does not belong to the application', function () {
        $this->action->__invoke($this->application, Person::factory()->create());
    })->throws(PrivacyPolicyAndCreditGuideException::class);

    it('throws an error if the recipient has insufficient contact details', function () {
        $this->person->update([
            'email' => null,
        ]);

        $this->action->__invoke($this->application, $this->person);
    })->throws(PrivacyPolicyAndCreditGuideException::class);

    it('throws an HTTP Exception if it can not create a new privacy disclosure', function () {
        $this->action->__invoke($this->application, $this->person);
    })->throws(HttpException::class);

    it('will create a new policy disclosure if the user does not have one', function () {
        Queue::fake();

        expect($this->person->privacyDisclosure)->toBeNull();

        expect(
            $newPrivacyDisclosure = $this->action->__invoke($this->application, $this->person)
        )->not->toBeNull();

        Queue::assertPushed(function (CreatePrivacyAndCreditGuide $job): bool {
            expect($job->person->id)
                ->toBe($this->person->id);

            return true;
        });
        Queue::assertPushed(function (SendPrivacyAndCreditGuideNotification $job) use ($newPrivacyDisclosure): bool {
            expect($job->privacyDisclosure)
                ->id->toBe($newPrivacyDisclosure->id)
                ->status->toBe(PrivacyDisclosureStatus::Current);

            return true;
        });
    });

    it('will not create a new policy disclosure if the user details have not changed and one exists', function () {
        Queue::fake();

        $existingDisclosure = $this->person->privacyDisclosures()->create([
            'application_id' => $this->application->id,
            'loan_writer_id' => $this->application->loan_writer?->id,
            'first_name' => $this->person->first_name,
            'middle_name' => $this->person->middle_name,
            'last_name' => $this->person->last_name,
            'email' => $this->person->email,
            'phone' => $this->person->mobile_phone,
        ]);

        expect(
            $this->action->__invoke($this->application, $this->person)
        )->id->toBe($existingDisclosure->id);

        expect($existingDisclosure->fresh())->status->toBe(PrivacyDisclosureStatus::Current);

        Queue::assertNotPushed(CreatePrivacyAndCreditGuide::class);
        Queue::assertPushed(function (SendPrivacyAndCreditGuideNotification $job) use ($existingDisclosure): bool {
            expect($job->privacyDisclosure)
                ->id->toBe($existingDisclosure->id)
                ->status->toBe(PrivacyDisclosureStatus::Current);

            return true;
        });
    });

    it('will create a new policy disclosure if the existing policy was voided', function () {
        Queue::fake();

        $existingDisclosure = $this->person->privacyDisclosures()->create([
            'application_id' => $this->application->id,
            'loan_writer_id' => $this->application->loan_writer?->id,
            'first_name' => $this->person->first_name,
            'middle_name' => $this->person->middle_name,
            'last_name' => $this->person->last_name,
            'email' => $this->person->email,
            'phone' => $this->person->mobile_phone,
        ]);

        $this->person->update([
            'email' => 'joe@email.change',
        ]);

        expect(
            $newPrivacyDisclosure = $this->action->__invoke($this->application, $this->person)
        )
            ->id->not->toBe($existingDisclosure->id)
            ->status->toBe(PrivacyDisclosureStatus::Current);

        expect($existingDisclosure->fresh())->status->toBe(PrivacyDisclosureStatus::Void);

        Queue::assertPushed(function (CreatePrivacyAndCreditGuide $job): bool {
            expect($job->person->id)
                ->toBe($this->person->id);

            return true;
        });
        Queue::assertPushed(function (SendPrivacyAndCreditGuideNotification $job) use ($newPrivacyDisclosure): bool {
            expect($job->privacyDisclosure)
                ->id->toBe($newPrivacyDisclosure->id)
                ->status->toBe(PrivacyDisclosureStatus::Current);

            return true;
        });
    });
});
