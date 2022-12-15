<?php

namespace Tests\Concerns;

use App\Http\Helpers\JsonApi\Resources;
use App\User;
use Illuminate\Support\Facades\App;
use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;

trait AuthenticatesApiUsers
{
    public function resolveActor(string $actor, bool $testing = true): ?User
    {
        if ($testing) {
            $actor = "testing.{$actor}";
        }

        return Resources::getModel('users')->firstWhere('username', $actor);
    }

    public function b2cUser(array $attributes = []): ?User
    {
        return FactoryHelpers::factory('users')->states('active', 'b2c')->create($attributes);
    }

    /**
     * Convenience method when running tests as a global `$actor`.
     *
     * Set a `protected User $actor` property on the consuming class.
     */
    public function authenticateAsActor(): array
    {
        return $this->authenticateAs($this->actor);
    }

    /**
     * Generate a guest access token and return relevant authorisation header.
     *
     * @param  \Laravel\Passport\Client  $client  If no client provided, a new one will be created
     * @return array<string, string>
     */
    public function authenticateAsGuest(Client $client = null): array
    {
        $client ??= $this->createClient();

        $token = $this
            ->postJson(route('passport.token'), [
                'client_id' => $client->id,
                'client_secret' => $client->secret,
                'grant_type' => 'client_credentials',
            ])
            ->json('access_token');

        return ['Authorization' => "Bearer {$token}"];
    }

    /**
     * Generate a password grant token and return relevant authorisation header.
     *
     * @param  \App\User  $user
     * @param  string  $password
     * @return array<string, string>
     */
    public function authenticateAs(User $user, string $password = 'secret', array $customHeaders = []): array
    {
        $client = $this->createClient($user);

        if (! blank($customHeaders)) {
            $token = $this
            ->withHeaders($customHeaders)
                ->postJson(route('passport.token'), [
                    'client_id' => $client->id,
                    'client_secret' => $client->secret,
                    'username' => $user->username,
                    'password' => $password,
                    'grant_type' => 'password',

                ])
                ->json('access_token', '');
        } else {
            $token = $this
            ->postJson(route('passport.token'), [
                    'client_id' => $client->id,
                    'client_secret' => $client->secret,
                    'username' => $user->username,
                    'password' => $password,
                    'grant_type' => 'password',

                ])
                ->json('access_token', '');
        }

        return ['Authorization' => "Bearer {$token}"];
    }

    /**
     * Create a new client credentials OAuth Client.
     *
     * @param  \App\User|null  $user  When supplied, returns a password grant client, else return a client credentials client.
     * @param  bool  $personal  Whether or not to create a personal access client.
     * @return \Laravel\Passport\Client
     */
    public function createClient(?User $user = null, bool $personal = false): Client
    {
        if ($personal) {
            return App::make(ClientRepository::class)->createPersonalAccessClient($user ? $user->id : null, 'Personal Access Client', '');
        }

        if ($user) {
            return App::make(ClientRepository::class)->createPasswordGrantClient($user->id, 'Password grant client', '');
        }

        return App::make(ClientRepository::class)->create(null, 'Client credentials', '');
    }
}
