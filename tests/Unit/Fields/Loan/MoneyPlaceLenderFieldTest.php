<?php

use App\DataTransferObjects\Lender\Loan as LenderLoan;
use App\Lenders\Integrations\MoneyPlace\Enum\Purpose;
use App\Models\Application\Loan;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles null lender field', function () {
    $loan = Loan::factory()->create([
        'lender' => null,
    ]);

    $this->assertNull($loan->lender->moneyPlace->purpose);
});

it('can access lender field data', function () {
    $loan = Loan::factory()->make([
        'lender' => [
            'moneyPlace' => [
                'purpose' => Purpose::debtConsolidation(),
                'term' => 3,
            ],
        ],
    ]);

    EnumAssertions::assertSameEnum(Purpose::debtConsolidation(), $loan->lender->moneyPlace->purpose);
    $this->assertSame(3, $loan->lender->moneyPlace->term);

    expect($loan->lender->moneyPlace->toArray())->toMatchSnapshot();
});

it('can update lender field data', function () {

    $loan = Loan::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'purpose' => Purpose::debtConsolidation(),
                'term' => 3,
            ],
        ],
    ]);

    $loan->lender->moneyPlace->purpose = Purpose::wedding();
    $loan->lender->moneyPlace->term = 5;

    $loan->save();

    EnumAssertions::assertSameEnum(Purpose::wedding(), $loan->lender->moneyPlace->purpose);
    $this->assertSame(5, $loan->lender->moneyPlace->term);
});

it('can set a lender field null', function () {
    $loan = Loan::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'purpose' => Purpose::debtConsolidation(),
                'term' => 3,
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderLoan::class, $loan->lender);

    EnumAssertions::assertSameEnum(Purpose::debtConsolidation(), $loan->lender->moneyPlace->purpose);
    $this->assertSame(3, $loan->lender->moneyPlace->term);

    $loan->lender->moneyPlace->purpose = null;
    $loan->lender->moneyPlace->term = null;

    $this->assertNull($loan->lender->moneyPlace->purpose);
    $this->assertNull($loan->lender->moneyPlace->term);

    $loan->save();

    $this->assertNull($loan->lender->moneyPlace->purpose);
    $this->assertNull($loan->lender->moneyPlace->term);
});

it('can persist a lender field as null', function () {
    $loan = Loan::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'purpose' => Purpose::debtConsolidation(),
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderLoan::class, $loan->lender);

    $loan->update([
        'lender' => null,
    ]);

    $this->assertInstanceOf(LenderLoan::class, $loan->lender);
    $this->assertNull($loan->lender->moneyPlace->purpose);
    $this->assertNull($loan->lender->moneyPlace->term);
});
