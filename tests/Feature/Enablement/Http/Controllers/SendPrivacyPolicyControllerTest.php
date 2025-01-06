<?php

declare(strict_types=1);

use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Documents\Jobs\SendPrivacyAndCreditGuideNotification;
use App\Enablement\Data\Responses\PrivacyAndCreditGuideData;
use App\Enablement\Http\Controllers\SendPrivacyPolicyController;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(SendPrivacyPolicyController::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        $this->person = $this->application->people->first();
    });

    it('authorises the endpoint', function () {
        postJson(route('api.v2.applications.enablement.send-privacy-policy', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertUnauthorized();
    });

    it('prevents the privacy policy dispatch for unauthorised users', function () {
        Passport::actingAs(User::factory()->active()->create());

        postJson(route('api.v2.applications.enablement.send-privacy-policy', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))->assertForbidden();
    });

    it('will dispatch the privacy policy and credit guide', function () {
        Queue::fake();

        Passport::actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.send-privacy-policy', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]))
            ->assertCreated()
            ->tap(function ($response) {
                expect($response)->toHaveDataStructure(PrivacyAndCreditGuideData::class);

                Queue::assertPushed(function (CreatePrivacyAndCreditGuide $job): bool {
                    expect($job->person)
                        ->id->toBe($this->person->id)
                        ->privacyDisclosure->not->toBeNull();

                    return true;
                });
                Queue::assertPushed(function (SendPrivacyAndCreditGuideNotification $job) use ($response): bool {
                    expect($job->privacyDisclosure)
                        ->status->name->toBe($response->json('status'));

                    return true;
                });
            });
    });

    it('will dispatch the privacy policy for commercial lending application', function () {
        Queue::fake();

        Passport::actingAs($this->actor);

        // Application.
        $application = Application::factory()->commercialLending()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
            'type' => ApplicationType::commercialLending()->value,
        ]);

        // Loan.
        $application->loan()->save(
            Loan::factory()->create([
                'kind_id' => Kinds\Loan::company()->value,
                'loan_type' => LoanType::unknown()->value,
                'finance_for_business_purposes' => YesNo::Yes->value,
            ])
        );

        // Primary Borrower.
        $primaryBorrower = $application->businesses()->save(
            Business::factory()
                ->create([
                    'kind_id' => Kinds\Business::company()->value,
                ])
        );

        AddApplicationPart::make($application)
            ->add($primaryBorrower)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $person = $application->people()->save(
            Person::factory()->create([
                'first_name' => 'George',
                'last_name' => 'Smith',
                'mobile_phone' => '0400000000',
                'email' => 'george.smith@smithscaffolding.com',
            ])
        );

        AddApplicationPart::make($application)
            ->add($person)
            ->to($primaryBorrower)
            ->as(Kinds\Part::director())
            ->save();

        postJson(route('api.v2.applications.enablement.send-privacy-policy', [
            'application' => $application->guid,
            'person' => $person->id,
        ]))
            ->assertCreated()
            ->tap(function ($response) use ($person) {
                expect($response)->toHaveDataStructure(PrivacyAndCreditGuideData::class);

                Queue::assertPushed(function (CreatePrivacyAndCreditGuide $job) use ($person): bool {
                    expect($job->person)
                        ->id->toBe($person->id)
                        ->privacyDisclosure->not->toBeNull();

                    return true;
                });
                Queue::assertPushed(function (SendPrivacyAndCreditGuideNotification $job) use ($response): bool {
                    expect($job->privacyDisclosure)
                        ->status->name->toBe($response->json('status'));

                    return true;
                });
            });
    });
});
