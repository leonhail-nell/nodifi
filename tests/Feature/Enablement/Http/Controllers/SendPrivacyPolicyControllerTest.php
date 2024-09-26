<?php

declare(strict_types=1);

use App\Documents\Jobs\CreatePrivacyAndCreditGuide;
use App\Documents\Jobs\SendPrivacyAndCreditGuideNotification;
use App\Enablement\Data\Responses\PrivacyAndCreditGuideData;
use App\Enablement\Http\Controllers\SendPrivacyPolicyController;
use App\Models\Application\Application;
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
});
