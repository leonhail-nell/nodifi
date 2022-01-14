<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Contracts\Client;
use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use App\Nodifi\SimpleKyc\Resources\Application;
use Illuminate\Support\Facades\App;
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
