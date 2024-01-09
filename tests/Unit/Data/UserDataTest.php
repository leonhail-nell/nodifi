<?php

declare(strict_types=1);

namespace Tests\Unit\Data;

use App\Data\UserData;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('falls back to username when name is empty', function (): void {
    $user = User::factory()->create([
        'first_name' => null,
        'last_name' => null,
    ]);

    $this->assertEquals(
        $user->username,
        UserData::from($user)->name,
    );
});

it('creates a user with group data', function (): void {
    $user = User::factory()
        ->grouped()
        ->withDefaultGroup()
        ->create();

    $this->assertInstanceOf(UserData::class, $data = UserData::from($user));
    $this->assertCount(2, $data->groups);
    $this->assertEquals($user->defaultGroup->id, $data->defaultGroup->id);
});
