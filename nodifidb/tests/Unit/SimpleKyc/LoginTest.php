<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class LoginTest extends TestCase
{
    /**
     * @test
     * @group SimpleKyc
     */
    public function it_can_login_to_the_simplekyc_api()
    {
        tap(App::make(Client::class), function (Client $client) {
            $this->assertNotNull($client->token());
        });
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_handles_invalid_login_credentials()
    {
        Config::set(['services.simplekyc.api.username' => '']);

        $this->expectException(LoginFailedException::class);

        tap(app(Client::class), function (Client $client) {
            $this->assertNull($client->token());
            $this->assertTrue($client->hasClientError());
        });
    }

    /**
     * @test
     * @group SimpleKyc
     */
    public function it_handles_missing_missing_subscription_key()
    {
        Config::set(['services.simplekyc.ocp_apim_subscription_key' => '']);

        $this->expectException(LoginFailedException::class);

        tap(app(Client::class), function (Client $client) {
            $this->assertNull($client->token());
            $this->assertTrue($client->hasClientError());
        });
    }
}
