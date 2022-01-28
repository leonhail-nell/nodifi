<?php

namespace Tests\Concerns;

use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;

trait CreatesGuestTokens
{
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

    public function createClient(): Client
    {
        return (new ClientRepository)->create(null, 'Client Credentials', '');
    }
}
