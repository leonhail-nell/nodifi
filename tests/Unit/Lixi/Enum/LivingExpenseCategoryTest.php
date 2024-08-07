<?php

namespace Tests\Unit\Lixi\Enum;

use App\Nodifi\Lixi\Enum\LivingExpenseCategory;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi');

it('can handle expense categories by category', function () {
    $this->assertSame(
        'clothingAndPersonalCare',
        LivingExpenseCategory::from('Clothing and personal care')->label
    );
});

it('can handle expense categories by mycrm description', function () {
    $this->assertSame(
        'cinemaConcertsMemberships',
        LivingExpenseCategory::from('Cinema/Concerts/Memberships')->label
    );
});
