<?php

namespace Tests\Feature\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;

/**
 * @group SimpleKyc
 */
class LoginTest extends SimpleKyc
{
    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_can_login_to_the_simplekyc_api(): void
    {
        $this->assertNotNull(App::make(Client::class)->token());
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_does_not_login_multiple_times(): void
    {
        $token = App::make(Client::class)->token();

        $this->assertSame($token, App::make(Client::class)->token());
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_handles_invalid_login_credentials(): void
    {
        Config::set(['services.simplekyc.api.username' => '']);

        $this->expectException(LoginFailedException::class);
        $this->expectExceptionCode(401);

        app(Client::class);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Integration
     */
    public function it_handles_missing_missing_subscription_key(): void
    {
        Config::set(['services.simplekyc.ocp_apim_subscription_key' => '']);

        $this->expectException(LoginFailedException::class);
        $this->expectExceptionCode(401);

        app(Client::class);
    }
}
