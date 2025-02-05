<?php

declare(strict_types=1);

use App\Enablement\Actions\ToggleApplicationLocked;
use App\Models\Application\Application;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->action = app(ToggleApplicationLocked::class);
});

describe(ToggleApplicationLocked::class, function () {
    it('updates loans resource successfully', function () {
        $user = User::factory()->create();
        $application = Application::factory()->create([
            'locked' => false,
            'referred_by_id' => $user->id,
        ]);

        $this->action->__invoke($application, $user);
    })->throws(AuthorizationException::class);

    it('updates will toggle the application locked state', function (bool $isLocked, bool $expected) {
        $user = User::factory()->create();
        $application = Application::factory()->create([
            'locked' => $isLocked,
        ]);

        expect($this->action->__invoke($application, $user))
            ->isLocked()->toBe($expected);
    })->with([
        'Toggle from Locked State' => [true, false],
        'Toggle from Unlocked State' => [false, true],
    ]);
});
