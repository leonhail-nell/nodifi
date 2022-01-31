<?php

namespace Tests\Concerns;

use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;

trait CreatesGuestTokens
{
    /**
     * Generate a guest access_token.
     *
     * @param  \Laravel\Passport\Client  $client  If no client provided, a new one will be created
     * @return string
     */
    public function guestToken(Client $client = null): string
    {
        $client ??= $this->createClient();

        $response = $this
            ->postJson(route('passport.token'), [
                'client_id' => $client->id,
                'client_secret' => $client->secret,
                'grant_type' => 'client_credentials',
            ]);

        return $response->json('access_token');
    }

    /**
     * Create a new client credentials OAuth Client.
     *
     * @return \Laravel\Passport\Client
     */
    public function createClient(): Client
    {
        return (new ClientRepository)->create(null, 'Client Credentials', '');
    }
}
