<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TenantedTestCase;

class PassportAuthenticationTest extends TenantedTestCase
{
    /** @test */
    public function it_can_authenticate_a_passport_user()
    {
        $user = User::factory()->active()->create([
            'username' => 'testing.passport',
            'password' => Hash::make('extremely-secret'),
        ]);

        tap($this->authenticateAs($user, 'extremely-secret'), function (array $response) {
            $this->assertArrayHasKey('Authorization', $response);
            $this->assertTrue(Str::of($response['Authorization'])->after(' ')->isNotEmpty());
        });
    }
}
