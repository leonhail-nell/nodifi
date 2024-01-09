<?php

declare(strict_types=1);

use App\DataTransferObjects\Lender\Loan as LenderLoan;
use App\Lenders\Integrations\Money3\Enum\LoanType;
use App\Models\Application\Loan;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles null lender field', function () {
    $loan = Loan::factory()->create([
        'lender' => null,
    ]);

    $this->assertNull($loan->lender->money3->loanType);
});

it('can access lender field data', function () {
    $loan = Loan::factory()->make([
        'lender' => [
            'money3' => [
                'loanType' => LoanType::carPurchase(),
            ],
        ],
    ]);

    EnumAssertions::assertSameEnum(LoanType::carPurchase(), $loan->lender->money3->loanType);

    expect($loan->lender->money3->toArray())->toMatchSnapshot();
});

it('can update lender field data', function () {

    $loan = Loan::factory()->create([
        'lender' => [
            'money3' => [
                'loanType' => LoanType::carPurchase(),
            ],
        ],
    ]);

    $loan->lender->money3->loanType = LoanType::boatPurchase();

    EnumAssertions::assertSameEnum(LoanType::boatPurchase(), $loan->lender->money3->loanType);

    $loan->save();

    tap($loan->fresh(), function (Loan $loan) {
        EnumAssertions::assertSameEnum(LoanType::boatPurchase(), $loan->lender->money3->loanType);
    });
});

it('can set a lender field null', function () {
    $loan = Loan::factory()->create([
        'lender' => [
            'money3' => [
                'loanType' => LoanType::carPurchase(),
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderLoan::class, $loan->lender);

    EnumAssertions::assertSameEnum(LoanType::carPurchase(), $loan->lender->money3->loanType);

    $loan->lender->money3->loanType = null;

    $this->assertNull($loan->lender->money3->loanType);

    $loan->save();

    $this->assertNull($loan->lender->money3->loanType);
});

it('can persist a lender field as null', function () {
    $loan = Loan::factory()->create([
        'lender' => [
            'money3' => [
                'loanType' => LoanType::carPurchase(),
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderLoan::class, $loan->lender);

    $loan->update([
        'lender' => null,
    ]);

    $this->assertInstanceOf(LenderLoan::class, $loan->lender);
    $this->assertNull($loan->lender->money3->loanType);
});
