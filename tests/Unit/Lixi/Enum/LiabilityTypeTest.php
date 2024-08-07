<?php

use App\Nodifi\Lixi\Enum\LiabilityType;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi');

it('can handle liability types', function () {
    $this->assertSame(
        'amortisingHomeLoan',
        LiabilityType::from('Amortising Home Loan')->label
    );
});

it('can handle expense categories by mycrm description', function () {
    $this->assertSame(
        'ATOCentrelinkDebt',
        LiabilityType::from('ATO Centrelink Debt')->label
    );
});
