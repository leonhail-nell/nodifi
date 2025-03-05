<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(\App\Enablement\Http\Controllers\GenerateBrokerAcknowledgementController::class, function () {
    it('authorises the endpoint', function () {
        $application = Application::factory()->withLoan()->withPrimaryIndividualApplicant()->create([
            'owner_user_id' => ($this->resolveActor('user'))->id,
        ]);

        postJson(route('api.v2.applications.enablement.broker-acknowledgement.recipients.generate', [
            'application' => $application->guid,
            'person' => $application->primaryApplicant()->id,
        ]))->assertUnauthorized();
    });

    it('generates a pdf', function () {
        Passport::actingAs($user = $this->resolveActor('user'));

        $application = Application::factory()->withLoan()->withPrimaryIndividualApplicant()->create([
            'owner_user_id' => $user->id,
        ]);

        postJson(route('api.v2.applications.enablement.broker-acknowledgement.recipients.generate', [
            'application' => $application->guid,
            'person' => $application->primaryApplicant()->id,
        ]))->assertOk();
    });
});
