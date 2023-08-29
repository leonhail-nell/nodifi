<?php

namespace Tests\Unit\Lenders\Credentials;

use App\Lenders\Credentials\PasswordDigest\Packed;
use Tests\TestCase;

class PackedTest extends TestCase
{
    /** @test */
    public function it_packs_input_tokens()
    {
        $packed = new Packed('ABC123DEF456', '2023-06-28T17:08:00.123Z', 'password');

        $this->assertSame(pack('Z*', 'ABC123DEF456'), $packed->nonce);
        $this->assertSame(pack('a*', '2023-06-28T17:08:00.123Z'), $packed->timestamp);
        $this->assertSame(pack('a*', 'password'), $packed->password);
    }
}
