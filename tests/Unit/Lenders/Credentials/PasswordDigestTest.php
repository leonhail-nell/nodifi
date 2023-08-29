<?php

namespace Tests\Unit\Lenders\Credentials;

use App\Lenders\Credentials\PasswordDigest;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PasswordDigestTest extends TestCase
{
    /** @test */
    public function it_generates_digest_timestamp()
    {
        Carbon::setTestNow('2023-06-28 14:45:00.123456');

        $digest = new PasswordDigest('username', 'password');

        $this->assertSame('2023-06-28T14:45:00.123Z', $digest->timestamp);
    }

    /** @test */
    public function it_generates_packed_values()
    {
        Carbon::setTestNow('2023-06-28 14:45:00.123456');

        $digest = new PasswordDigest('username', 'password');

        $this->assertSame($digest->nonce, unpack('Z*', $digest->packed->nonce)[1]);
        $this->assertSame(pack('a*', '2023-06-28T14:45:00.123Z'), $digest->packed->timestamp);
        $this->assertSame(pack('a*', 'password'), $digest->packed->password);
        $this->assertMatchesRegularExpression('/UsernameToken-[A-Z0-9]{26}/', $digest->token);
    }

    /** @test */
    public function it_can_specify_the_nonce_generator()
    {
        $digest = new PasswordDigest('username', 'password', fn () => 'ABC123DEF456');

        $this->assertSame('ABC123DEF456', $digest->nonce);
    }

    /** @test */
    public function it_generates_password_digest()
    {
        Carbon::setTestNow('2023-06-28 14:45:00.123456');

        $digest = new PasswordDigest('username', 'password', fn () => 'A1B2C3D4E5F6');

        $this->assertSame(
            '7d7b49d776d54434e4dcb2247282cb52ccf2f2e6',
            unpack('H*', base64_decode($digest->password))[1]
        );
    }
}
