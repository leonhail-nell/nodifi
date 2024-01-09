<?php

namespace Tests\Unit\Lixi\Enum;

use App\Nodifi\Lixi\Enum\SecurityPriority;
use Tests\TestCase;

class SecurityPriorityTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider securityPriorityProvider
     */
    public function it_identifies_a_mortgate(SecurityPriority $priority, bool $isMortgage): void
    {
        $this->assertSame($isMortgage, $priority->isMortgage());
    }

    public static function securityPriorityProvider(): iterable
    {
        yield 'First Mortgage' => [SecurityPriority::firstMortgage(), true];
        yield 'Second Mortgage' => [SecurityPriority::secondMortgage(), true];
        yield 'Third Mortgage' => [SecurityPriority::thirdMortgage(), true];
        yield 'Unregistered Mortgage' => [SecurityPriority::unregisteredMortgage(), true];
        yield 'Registered Security' => [SecurityPriority::registeredSecurity(), false];
        yield 'Second after DHS' => [SecurityPriority::secondAfterDSH(), false];
    }
}
