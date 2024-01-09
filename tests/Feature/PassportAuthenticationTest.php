<?php

declare(strict_types=1);

use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can authenticate a passport user', function () {
    $user = User::factory()->active()->create([
        'username' => 'testing.passport',
        'password' => Hash::make('extremely-secret'),
    ]);

    tap($this->authenticateAs($user, 'extremely-secret'), function (array $response) {
        $this->assertArrayHasKey('Authorization', $response);
        $this->assertTrue(Str::of($response['Authorization'])->after(' ')->isNotEmpty());
    });
});
