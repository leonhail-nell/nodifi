<?php

declare(strict_types=1);

use App\Enablement\Actions\ChangeApplicationOwner;
use App\Models\Application\Application;
use App\User;
use Tests\Concerns\AssertsApplications;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AssertsApplications::class
)->group('Applications', 'Enablement');

describe(ChangeApplicationOwner::class, function () {
    beforeEach(function () {
        $this->action = app(ChangeApplicationOwner::class);
    });

    it('changes the owner of an application', function () {
        $originalOwner = $this->resolveActor('admin');
        $newOwner = User::factory()->create();

        $application = Application::factory()
            ->for($originalOwner, 'owner')
            ->create();

        $updatedApplication = $this->action->__invoke(
            application: $application,
            owner: $newOwner
        );

        expect($updatedApplication)
            ->toBeInstanceOf(Application::class)
            ->owner_user_id->toBe($newOwner->id);

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'owner_user_id' => $newOwner->id,
        ]);

        $this->assertDatabaseMissing('applications', [
            'id' => $application->id,
            'owner_user_id' => $originalOwner->id,
        ]);
    });

    it('handles applications with no existing owner', function () {
        $newOwner = User::factory()->create();

        $application = Application::factory()
            ->create();

        expect($application->owner_user_id)->toBeNull();

        $updatedApplication = $this->action->__invoke(
            application: $application,
            owner: $newOwner
        );

        expect($updatedApplication->owner_user_id)->toBe($newOwner->id);
    });
});
