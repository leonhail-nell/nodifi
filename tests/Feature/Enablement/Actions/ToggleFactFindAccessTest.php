<?php

declare(strict_types=1);

use App\Enablement\Actions\ToggleFactFindAccess;
use App\Models\Application\Application;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->action = app(ToggleFactFindAccess::class);
});

describe(ToggleFactFindAccess::class, function () {
    it('throws authorization exception when user cannot update application', function () {
        $user = User::factory()->create();
        $application = Application::factory()->create();

        $this->action->__invoke($application, $user);
    })->throws(AuthorizationException::class);

    it('throws authorization exception for B2C users', function () {
        $user = User::factory()->b2c()->create();
        $application = Application::factory()->create([
            'owner_user_id' => $user->id,
        ]);

        $this->action->__invoke($application, $user);
    })->throws(AuthorizationException::class);

    it('throws authorization exception for customer portal users', function () {
        $user = User::factory()->customer()->create();
        $application = Application::factory()->create([
            'owner_user_id' => $user->id,
        ]);

        $this->action->__invoke($application, $user);
    })->throws(AuthorizationException::class);

    it('toggles the application fact find access state when user is authorised', function (bool $isFactFindLocked, bool $expected) {
        $user = User::factory()->b2b()->create(); // Use B2B user to pass the B2C check
        $application = Application::factory()->create([
            'fact_find_locked' => $isFactFindLocked,
            'owner_user_id' => $user->id, // Make user the owner so they have update permission
        ]);

        $result = $this->action->__invoke($application, $user);

        expect($result->fact_find_locked)->toBe($expected);
    })->with([
        'Toggle from Fact Find Locked State' => [true, false],
        'Toggle from Fact Find Unlocked State' => [false, true],
    ]);
});
