<?php

declare(strict_types=1);

use App\Nodifi\Enum\Values\PersonalLoanReason;
use Tests\TestCase;

uses(TestCase::class);

describe(PersonalLoanReason::class, function () {
    it('correctly maps from loan options', function (string $reason, ?PersonalLoanReason $nodifiReason) {
        expect(PersonalLoanReason::fromLoanOptions($reason))->toEqual($nodifiReason);
    })->with([
        'Debt consolidation' => ['Debt Consolidation', fn () => PersonalLoanReason::debtConsolidation()],
        'Wedding Expenses' => ['Wedding Expenses', fn () => PersonalLoanReason::wedding()],
        'Education' => ['Education Expenses', fn () => PersonalLoanReason::education()],
        'Medical Expenses' => ['Medical Expenses', fn () => PersonalLoanReason::medicalExpenses()],
        'Purchase Vehicle' => ['Purchase Vehicle', fn () => PersonalLoanReason::motorOrLeisureVehicle()],
        'Holiday Expenses' => ['Holiday Expenses', fn () => PersonalLoanReason::travel()],
        'Home Improvements' => ['Home Improvements', fn () => PersonalLoanReason::homeImprovements()],
        'Consumer Goods' => ['Consumer Goods', fn () => PersonalLoanReason::furnitureandAppliances()],
        'Other' => ['Other', fn () => PersonalLoanReason::other()],
        'Spaghetti' => ['Spaghetti', null],
    ]);

    it('handles empty personal loan reason', function () {
        expect(PersonalLoanReason::fromLixi(''))->toBeNull();
        expect(PersonalLoanReason::fromLixi(null))->toBeNull();
    });

    it('handles otherwise unmapped loan reason', function () {
        expect(PersonalLoanReason::fromLixi('Spaghetti'))->toEqual(PersonalLoanReason::other());
    });
});
