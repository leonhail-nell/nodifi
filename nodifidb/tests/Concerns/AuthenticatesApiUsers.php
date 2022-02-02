<?php

namespace Tests\Concerns;

use App\User;
use Illuminate\Support\Facades\App;
use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;

trait AuthenticatesApiUsers
{
    /**
     * Generate a guest access_token.
     *
     * @param  \Laravel\Passport\Client  $client  If no client provided, a new one will be created
     * @return string
     */
    public function authenticateAsGuest(Client $client = null): string
    {
        $client ??= $this->createClient();

        return $this
            ->postJson(route('passport.token'), [
                'client_id' => $client->id,
                'client_secret' => $client->secret,
                'grant_type' => 'client_credentials',
            ])
            ->json('access_token');
    }

    public function authenticateAs(User $user, string $password = 'secret'): string
    {
        $client = $this->createClient($user);

        return $this
            ->postJson(route('passport.token'), [
                'client_id' => $client->id,
                'client_secret' => $client->secret,
                'username' => $user->username,
                'password' => $password,
                'grant_type' => 'password',
            ])
            ->json('access_token');
    }

    /**
     * Create a new client credentials OAuth Client.
     *
     * @return \Laravel\Passport\Client
     */
    public function createClient(?User $user = null): Client
    {
        $url = App::make('url')->to('');

        if ($user) {
            return App::make(ClientRepository::class)->createPasswordGrantClient($user->id, 'Testing', $url);
        }

        return App::make(ClientRepository::class)->create(null, 'Client credentials', $url);
    }
}
