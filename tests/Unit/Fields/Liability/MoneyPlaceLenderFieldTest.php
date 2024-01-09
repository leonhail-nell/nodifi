<?php

declare(strict_types=1);

use App\DataTransferObjects\Lender\Liability as LenderLiability;
use App\Lenders\Integrations\MoneyPlace\Enum\CreditCardPayment;
use App\Lenders\Integrations\MoneyPlace\Enum\PersonalLoanPayment;
use App\Models\Application\Liability;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles null lender field', function () {
    $liability = Liability::factory()->create([
        'lender' => null,
    ]);

    $this->assertNull($liability->lender->moneyPlace->close);
    $this->assertNull($liability->lender->moneyPlace->creditCardPayments);
    $this->assertNull($liability->lender->moneyPlace->newLimit);
    $this->assertNull($liability->lender->moneyPlace->personalLoanPayments);
    $this->assertNull($liability->lender->moneyPlace->reduce);
});

it('can access lender field data', function () {
    $liability = Liability::factory()->make([
        'lender' => [
            'moneyPlace' => [
                'close' => false,
                'creditCardPayments' => CreditCardPayment::completely(),
                'newLimit' => 123456,
                'personalLoanPayments' => PersonalLoanPayment::ahead(),
                'reduce' => true,
            ],
        ],
    ]);

    $this->assertFalse($liability->lender->moneyPlace->close);
    $this->assertTrue($liability->lender->moneyPlace->reduce);
    $this->assertEquals(123456, $liability->lender->moneyPlace->newLimit);

    EnumAssertions::assertSameEnum(CreditCardPayment::completely(), $liability->lender->moneyPlace->creditCardPayments);
    EnumAssertions::assertSameEnum(PersonalLoanPayment::ahead(), $liability->lender->moneyPlace->personalLoanPayments);

    expect($liability->lender->moneyPlace->toArray())->toMatchSnapshot();
});

it('can update lender field data', function () {

    $liability = Liability::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'close' => false,
                'creditCardPayments' => CreditCardPayment::completely(),
                'newLimit' => 123456,
                'personalLoanPayments' => PersonalLoanPayment::ahead(),
                'reduce' => true,
            ],
        ],
    ]);

    $liability->lender->moneyPlace->close = true;
    $liability->lender->moneyPlace->creditCardPayments = CreditCardPayment::behind();
    $liability->lender->moneyPlace->newLimit = 654321;
    $liability->lender->moneyPlace->personalLoanPayments = PersonalLoanPayment::behind();
    $liability->lender->moneyPlace->reduce = false;

    EnumAssertions::assertSameEnum(CreditCardPayment::behind(), $liability->lender->moneyPlace->creditCardPayments);
    EnumAssertions::assertSameEnum(PersonalLoanPayment::behind(), $liability->lender->moneyPlace->personalLoanPayments);
    $this->assertTrue($liability->lender->moneyPlace->close);
    $this->assertFalse($liability->lender->moneyPlace->reduce);
    $this->assertEquals(654321, $liability->lender->moneyPlace->newLimit);

    $liability->save();

    EnumAssertions::assertSameEnum(CreditCardPayment::behind(), $liability->lender->moneyPlace->creditCardPayments);
    EnumAssertions::assertSameEnum(PersonalLoanPayment::behind(), $liability->lender->moneyPlace->personalLoanPayments);

    tap($liability->fresh(), function (Liability $liability) {
        $this->assertTrue($liability->lender->moneyPlace->close);
        $this->assertFalse($liability->lender->moneyPlace->reduce);
        $this->assertEquals(654321, $liability->lender->moneyPlace->newLimit);
    });
});

it('can set a lender field null', function () {
    $liability = Liability::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'close' => false,
                'creditCardPayments' => CreditCardPayment::completely(),
                'newLimit' => 123456,
                'personalLoanPayments' => PersonalLoanPayment::ahead(),
                'reduce' => true,
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderLiability::class, $liability->lender);

    $liability->lender->moneyPlace->newLimit = null;

    $this->assertNull($liability->lender->moneyPlace->newLimit);

    $liability->save();

    $this->assertNull($liability->lender->moneyPlace->newLimit);
});

it('can persist a lender field as null', function () {
    $liability = Liability::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'close' => false,
                'creditCardPayments' => CreditCardPayment::completely(),
                'newLimit' => 123456,
                'personalLoanPayments' => PersonalLoanPayment::ahead(),
                'reduce' => true,
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderLiability::class, $liability->lender);

    $liability->update([
        'lender' => null,
    ]);

    $this->assertInstanceOf(LenderLiability::class, $liability->lender);
    $this->assertNull($liability->lender->moneyPlace->close);
    $this->assertNull($liability->lender->moneyPlace->creditCardPayments);
    $this->assertNull($liability->lender->moneyPlace->newLimit);
    $this->assertNull($liability->lender->moneyPlace->personalLoanPayments);
    $this->assertNull($liability->lender->moneyPlace->reduce);
});
