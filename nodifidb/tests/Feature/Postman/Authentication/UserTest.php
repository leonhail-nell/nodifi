<?php

namespace Tests\Feature\Postman\Authentication;

use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class UserTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;
    use MakesJsonApiRequests;

    /** @test */
    public function it_can_authenticate_as_a_regular_user()
    {
        $client = $this->createClient(
            $user = FactoryHelpers::factory('users')->states('active', 'registered')->create([
                'password' => Hash::make('secret'),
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
