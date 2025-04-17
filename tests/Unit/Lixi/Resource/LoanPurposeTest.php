<?php

declare(strict_types=1);

use App\Nodifi\Lixi\Enum\PrimaryPurposeLoanPurpose;
use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\LoanPurpose;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lixi', 'Lixi-Resource');

describe(LoanPurpose::class, function () {
    it('determines if loan is for business purposes', function (?PrimaryPurposeLoanPurpose $purpose, bool $expected) {
        $loanPurpose = new LoanPurpose([
            'primaryPurpose' => $purpose,
        ]);

        expect($loanPurpose)->isForBusinessPurposes()->toBe($expected);
    })->with([
        'Business' => [fn () => PrimaryPurposeLoanPurpose::business(), true],
        'Investment - non-residential' => [fn () => PrimaryPurposeLoanPurpose::investmentNonResidential(), true],
        'Investment - residential' => [fn () => PrimaryPurposeLoanPurpose::investmentResidential(), false],
        'Owner Occupied' => [fn () => PrimaryPurposeLoanPurpose::ownerOccupied(), false],
        'Personal' => [fn () => PrimaryPurposeLoanPurpose::personal(), false],
        'Unspecified' => [null, false],
    ]);
});
