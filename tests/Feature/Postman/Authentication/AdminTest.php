<?php

namespace Tests\Feature\Postman\Authentication;

use App\User;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class AdminTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    #[Test]
    public function it_can_authenticate_as_an_admin_user(): void
    {
        $client = $this->createClient(
            $user = User::factory()->active()->admin()->create([
                'password' => '$2y$10$SPoygOC05qJFpYSkze1dHO56u2geiZQ1qLAXZ/XFHpzl7IwqPEi5m', // secret
            ])
        );

        $token = $this
            ->postJson(route('passport.token'), [
                'client_id' => $client->id,
                'client_secret' => $client->secret,
                'username' => $user->username,
                'password' => 'secret',
                'grant_type' => 'password',
            ])
            ->assertOk()
            ->json('access_token');

        $this
            ->withResourceType('users')
            ->doRead($user->id, [], ['Authorization' => "Bearer {$token}"])
            ->assertFetchedOne($user);
    }
}
