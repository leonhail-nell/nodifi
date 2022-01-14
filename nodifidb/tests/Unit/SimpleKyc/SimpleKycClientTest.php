<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\SimpleKycClient;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class SimpleKycClientTest extends TestCase
{
    /**
     * @test
     * @group SimpleKyc
     */
    public function it_handles_an_invalid_bearer_token()
    {
        Config::set(['services.simplekyc.api.token' => 'thisisinvalid']);

        $this->expectException(LoginFailedException::class);
        $this->expectExceptionCode(401);
        // Place a token into cache so the API login is skipped, but will
        // still raise an authorisation exception that triggers reauth.
        Cache::put(
            SimpleKycClient::TOKEN_CACHE_KEY,
            'thisisinvalid-'.uniqid(),
            Date::now()->addSeconds(10)
        );

        /** @var Client $client */
        $client = App::make(Client::class);

        // A 401 will be returned for any endpoint with an invalid token, so the
        // fact that the ID below doesn't exist in this instance won't matter.
        $client->getApplication(
            Application::forId('1111-1111-1111-1111')
        );

        $this->assertTrue($client->hasClientError());
    }
}
