<?php

namespace Tests\Unit\Lenders\Credentials\Soap;

use App\Lenders\Credentials\PasswordDigest;
use App\Lenders\Credentials\Soap\WsSecurityHeaders;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

class WsSecurityHeadersTest extends TestCase
{
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2023-06-28 15:27:00.123456');
    }

    /** @test */
    public function it_generates_ws_security_headers()
    {
        $headers = new WsSecurityHeaders(
            $digest = new PasswordDigest('username', 'password', fn () => 'ABC123DEF456'),
        );

        $this->assertValidHeaders($digest, $headers);
    }

    /** @test */
    public function it_generates_headers_from_key_and_secret()
    {
        $headers = WsSecurityHeaders::fromCredentials('username', 'password', fn () => 'ABC123DEF456');

        $this->assertValidHeaders($headers->digest, $headers);
    }

    private function assertValidHeaders(PasswordDigest $digest, WsSecurityHeaders $headers): void
    {
        $headers = $headers->toArray();

        $this->assertSame($digest->token, Arr::get($headers, 'wsse:Security.wsse:UsernameToken._attributes.wsu:Id'));
        $this->assertSame('username', Arr::get($headers, 'wsse:Security.wsse:UsernameToken.wsse:Username'));
        $this->assertSame($digest->password, Arr::get($headers, 'wsse:Security.wsse:UsernameToken.wsse:Password._value'));
        $this->assertSame(base64_encode($digest->packed->nonce), Arr::get($headers, 'wsse:Security.wsse:UsernameToken.wsse:Nonce._value'));
        $this->assertSame('2023-06-28T15:27:00.123Z', Arr::get($headers, 'wsse:Security.wsse:UsernameToken.wsu:Created'));

        $this->assertMatchesJsonSnapshot(Arr::except($headers, [
            // The token is randomised on each instantiation
            'wsse:Security.wsse:UsernameToken._attributes.wsu:Id',
        ]));
    }
}
