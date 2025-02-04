<?php

declare(strict_types=1);

use App\Enablement\Data\Responses\PrivacyPolicyRecipientData;
use App\Enablement\Http\Controllers\GetPrivacyPolicyRecipientsController;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetPrivacyPolicyRecipientsController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()->commercialIndividual()->create([
            'owner_user_id' => ($this->resolveActor('user'))->id,
        ]);

        getJson(route('api.v2.applications.enablement.privacy-recipients', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('returns the interested parties for consumer applications', function () {
        $application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.privacy-recipients', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructureInCollection(PrivacyPolicyRecipientData::class)
                    ->and($response->json())
                    ->toHaveCount(2);
            });
    });

    it('returns all related people for commercial applications', function () {
        $application = Application::factory()->commercialTrustIndividualTrustee()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        getJson(route('api.v2.applications.enablement.privacy-recipients', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructureInCollection(PrivacyPolicyRecipientData::class)
                    ->and($response->json())
                    ->toHaveCount(3);
            });
    });

    it('does not return orphaned people', function () {
        $application = Application::factory()->commercialTrustIndividualTrustee()->create([
            'owner_user_id' => ($actor = $this->resolveActor('user'))->id,
        ]);

        Passport::actingAs($actor);

        $application->people()->save(Person::factory()->create());

        getJson(route('api.v2.applications.enablement.privacy-recipients', [
            'application' => $application->guid,
        ]))
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response)
                    ->toHaveDataStructureInCollection(PrivacyPolicyRecipientData::class)
                    ->and($response->json())
                    ->toHaveCount(3);
            });
    });
});
