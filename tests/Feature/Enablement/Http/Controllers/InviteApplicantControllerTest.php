<?php

declare(strict_types=1);

use App\Enablement\Http\Controllers\InviteApplicantController;
use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(InviteApplicantController::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()->consumerIndividualNbs()->create([
            'owner_user_id' => ($this->actor = $this->resolveActor('user'))->id,
        ]);

        $this->person = $this->application->people->first();

        $this->person->update([
            'email' => 'my-fake@email.com',
        ]);
    });

    it('authorises the endpoint', function () {
        postJson(route('api.v2.applications.enablement.invite-applicant', [
            'application' => $this->application->guid,
        ]), [])->assertUnauthorized();
    });

    it('rejects the request if the email does not exist on the application', function () {
        Passport::actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.invite-applicant', [
            'application' => $this->application->guid,
        ]), [
            'firstName' => 'Joey Joe',
            'lastName' => 'Joe',
            'email' => 'not-a-valid-email@test.com',
        ])
            ->assertBadRequest()
            ->assertValidationFields('email');
    });

    it('validates the request input', function () {
        Passport::actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.invite-applicant', [
            'application' => $this->application->guid,
        ]), [
            'firstName' => '',
            'lastName' => '',
            'email' => 'word',
        ])
            ->assertBadRequest()
            ->assertValidationFields('firstName', 'lastName', 'email');
    });

    it('successfully invites the applicant to the application.', function () {
        Passport::actingAs($this->actor);

        postJson(route('api.v2.applications.enablement.invite-applicant', [
            'application' => $this->application->guid,
        ]), [
            'firstName' => 'Joey Joe',
            'lastName' => 'Joe',
            'email' => 'my-fake@email.com',
        ])->assertNoContent();

        expect($this->application->refresh()->users->first()->email)
            ->toBe('my-fake@email.com');
    });
});
