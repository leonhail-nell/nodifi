<?php

namespace Tests\Unit\Lixi\Enum;

use App\Nodifi\Lixi\Enum\SecurityPriority;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi');

it('identifies a mortgage', function (SecurityPriority $priority, bool $isMortgage) {
    $this->assertSame($isMortgage, $priority->isMortgage());
})->with([
    'First Mortgage' => [SecurityPriority::firstMortgage(), true],
    'Second Mortgage' => [SecurityPriority::secondMortgage(), true],
    'Third Mortgage' => [SecurityPriority::thirdMortgage(), true],
    'Unregistered Mortgage' => [SecurityPriority::unregisteredMortgage(), true],
    'Registered Security' => [SecurityPriority::registeredSecurity(), false],
    'Second after DHS' => [SecurityPriority::secondAfterDSH(), false],
]);
