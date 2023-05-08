<?php

namespace Tests\Feature\Api\Contracts\Services;

use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class RegisterUserServiceTest extends TenantedTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();
        Passport::actingAs($this->resolveActor('admin'));
    }

    /** @test */
    public function it_can_register_a_user(): void
    {
        $this
            ->post(route('run-service', 'register-user'), [
                'data' => [
                    'first-name' => 'Hoity',
                    'last-name' => "O'Toity",
                    'email' => 'hoity.otoity@nodifi.com.au',
                    'password' => 'Secret123!',
                ],
            ])
            ->assertCreated()
            ->assertJsonSchema('schemas/services/register-user.json');
    }
}
