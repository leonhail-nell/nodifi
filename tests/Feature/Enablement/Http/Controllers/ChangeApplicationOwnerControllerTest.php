<?php

declare(strict_types=1);

use App\Data\Applications\ApplicationData;
use App\Enablement\Http\Controllers\ChangeApplicationOwnerController;
use App\Enums\Crm;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

describe(ChangeApplicationOwnerController::class, function () {
    beforeEach(function () {
        $this->actor = $this->resolveActor('group_app_manager');
        $this->actor->userSetting->forceFill([
            'can_select_app_owner_own' => 1,
            'can_select_app_owner_others' => 1,
        ])->save();

        $this->application = Application::factory()
            ->for(Group::factory()->create(['crm' => null]))
            ->for($this->actor, 'owner')
            ->create();
    });

    it('authenticates the endpoint', function () {
        $newOwner = User::factory()->create();

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => $newOwner->id,
            ]
        )
            ->assertUnauthorized();
    });

    it('successfully changes application owner for an accessible b2b user', function () {
        $newOwner = $this->resolveActor('user');

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => $newOwner->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) use ($newOwner) {
                expect($response)
                    ->toHaveDataStructure(ApplicationData::class)
                    ->and($response->json())
                    ->ownerName->toBe($newOwner->name);
            });

        expect($this->application->refresh()->owner_user_id)
            ->toBe($newOwner->id);
    });

    it('successfully changes application owner for an accessible b2b user using the standalone CRM', function () {
        $newOwner = $this->resolveActor('user');

        $this->application->group->forceFill([
            'crm' => Crm::NewCRM,
        ])->save();

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => $newOwner->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk()
            ->tap(function (TestResponse $response) use ($newOwner) {
                expect($response)
                    ->toHaveDataStructure(ApplicationData::class)
                    ->and($response->json())
                    ->ownerName->toBe($newOwner->name);
            });

        expect($this->application->refresh()->owner_user_id)
            ->toBe($newOwner->id);
    });

    it('validates assignTo user has correct permission set to assign to other', function () {
        $newOwner = $this->resolveActor('user');

        $this->actor->userSetting->updateQuietly([
            'can_select_app_owner_others' => 0,
        ]);

        Passport::actingAs($this->actor->refresh());

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => $newOwner->id,
            ],
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('assignTo');
    });

    it('validates assignTo user has correct permission set to assign to self', function () {
        $this->actor->userSetting->updateQuietly([
            'can_select_app_owner_own' => 0,
        ]);

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => $this->actor->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('assignTo');
    });

    it('validates assignTo is required', function () {
        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('assignTo');
    });

    it('validates assignTo exists in users table', function () {
        Passport::actingAs($this->actor);

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => 'non-existent-user-id',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('assignTo');
    });

    it('validates user is accessible to the provided application', function () {
        $inaccessibleUser = User::factory()->create();

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => $inaccessibleUser->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('assignTo');
    });

    it('prevents user from self assigning if user setting not set', function () {
        $this->actor = $this->resolveActor('admin');
        $this->actor->userSetting->forceFill([
            'can_select_app_owner_own' => 0,
            'can_select_app_owner_others' => 0,
        ])->save();

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => $this->actor->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('assignTo');
    });

    it('prevents user from assigning someone else if user setting not set', function () {
        $this->actor = $this->resolveActor('admin');
        $this->actor->userSetting->forceFill([
            'can_select_app_owner_own' => 1,
            'can_select_app_owner_others' => 0,
        ])->save();

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => $this->resolveActor('user')->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('assignTo');
    });

    it('returns not found for non-existent application', function () {
        $newOwner = User::factory()->create();

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', 'non-existent-id'),
            data: [
                'assignTo' => $newOwner->id,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertNotFound();
    });

    it('denies access when user cannot update the application', function () {
        $unauthorizedUser = $this->resolveActor('user');
        $newOwner = $this->resolveActor('admin');

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => $newOwner->id,
            ],
            headers: $this->authenticateAs($unauthorizedUser)
        )
            ->assertForbidden();
    });

    it('throws exception when application is linked to a CRM', function (Crm $crm) {
        withoutExceptionHandling();

        $newOwner = $this->resolveActor('user');

        $this->application
            ->group
            ->forceFill([
                'crm' => $crm->value,
            ])->save();

        patchJson(
            uri: route('api.v2.applications.enablement.change-application-owner', $this->application),
            data: [
                'assignTo' => $newOwner->id,
            ],
            headers: $this->authenticateAsActor()
        );
    })->with([
        'Application with MyCRM owning group' => Crm::MyCRM,
        'Application with NodifiCRM owning group' => Crm::NodifiCRM,
    ])->throws(RuntimeException::class, 'Cannot change ownership on an application linked to a crm.');
});
