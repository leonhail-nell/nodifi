<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\Resources\Application;
use App\Nodifi\SimpleKyc\SimpleKycClient;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Date;

/**
 * @group SimpleKyc
 */
class SimpleKycClientTest extends SimpleKyc
{
    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_handles_an_invalid_bearer_token(): void
    {
        // Place a token into cache so the API login is skipped, but will
        // still raise an authorisation exception that triggers reauth.
        Cache::put(
            SimpleKycClient::TOKEN_CACHE_KEY,
            'thisisinvalid-'.uniqid(),
            Date::now()->addSeconds(10)
        );

        /** @var Client $client */
        $client = App::make(Client::class);

        $client->getApplication(
            Application::forId('3929-1272-4948-3539')
        );

        $this->assertTrue($client->isOk());
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_accounts_for_expiring_bearer_token(): void
    {
        // Expire the cached token in 2 hours
        Config::set(['services.simplekyc.api.token_timeout' => 2 * 60 * 60]);

        Carbon::setTestNow(Date::now());

        // This will have logged in and stored a valid token
        $client = App::make(Client::class);
        $token = $client->token();

        // Token still valid
        Carbon::setTestNow(Date::now()->addHour());

        $this->assertSame($token, $client->token());

        // Token still valid
        Carbon::setTestNow(Date::now()->addHour());

        $this->assertSame($token, $client->token());

        // Token expired
        Carbon::setTestNow(Date::now()->addSecond());

        $this->assertNull($client->token());

        $this->expectException(SimpleKycClientException::class);
        $this->expectExceptionCode(400);

        // This will trigger a retry that refreshes the client token
        $client->getApplication(
            Application::forId('1111-1111-1111-1111')
        );

        $this->assertNotNull($client->token());
        $this->assertNotSame($token, $client->token());
    }
}
