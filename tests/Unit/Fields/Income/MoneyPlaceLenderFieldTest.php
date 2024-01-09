<?php

declare(strict_types=1);

use App\DataTransferObjects\Lender\Income as LenderIncome;
use App\Lenders\Integrations\MoneyPlace\Enum\Industry;
use App\Models\Application\Income;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles null lender field', function () {
    $income = Income::factory()->create([
        'lender' => null,
    ]);

    $this->assertNull($income->lender->moneyPlace->covidWfh);
    $this->assertNull($income->lender->moneyPlace->primaryPermanent);
    $this->assertNull($income->lender->moneyPlace->primaryHours);
    $this->assertNull($income->lender->moneyPlace->previousIndustry);
    $this->assertNull($income->lender->moneyPlace->primaryIndustry);
});

it('can access lender field data', function () {
    $income = Income::factory()->make([
        'lender' => [
            'moneyPlace' => [
                'covidWfh' => false,
                'primaryPermanent' => true,
                'primaryHours' => true,
                'previousIndustry' => Industry::bankingFinancialServices(),
                'primaryIndustry' => Industry::administrationOfficeSupport(),
            ],
        ],
    ]);

    $this->assertFalse($income->lender->moneyPlace->covidWfh);
    $this->assertTrue($income->lender->moneyPlace->primaryPermanent);
    $this->assertTrue($income->lender->moneyPlace->primaryHours);

    EnumAssertions::assertSameEnum(Industry::administrationOfficeSupport(), $income->lender->moneyPlace->primaryIndustry);
    EnumAssertions::assertSameEnum(Industry::bankingFinancialServices(), $income->lender->moneyPlace->previousIndustry);

    expect($income->lender->moneyPlace->toArray())->toMatchSnapshot();
});

it('can update lender field data', function () {

    $income = Income::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'covidWfh' => false,
                'primaryPermanent' => true,
                'primaryHours' => true,
                'previousIndustry' => Industry::bankingFinancialServices(),
                'primaryIndustry' => Industry::administrationOfficeSupport(),
            ],
        ],
    ]);

    $income->lender->moneyPlace->covidWfh = true;
    $income->lender->moneyPlace->primaryPermanent = false;
    $income->lender->moneyPlace->primaryHours = false;
    $income->lender->moneyPlace->primaryIndustry = Industry::consultingStrategy();
    $income->lender->moneyPlace->previousIndustry = Industry::farmingAnimalsConservation();

    EnumAssertions::assertSameEnum(Industry::consultingStrategy(), $income->lender->moneyPlace->primaryIndustry);
    $this->assertTrue($income->lender->moneyPlace->covidWfh);
    $this->assertFalse($income->lender->moneyPlace->primaryPermanent);
    $this->assertFalse($income->lender->moneyPlace->primaryHours);

    $income->save();

    EnumAssertions::assertSameEnum(Industry::consultingStrategy(), $income->lender->moneyPlace->primaryIndustry);
    EnumAssertions::assertSameEnum(Industry::farmingAnimalsConservation(), $income->lender->moneyPlace->previousIndustry);

    tap($income->fresh(), function (Income $income) {
        $this->assertTrue($income->lender->moneyPlace->covidWfh);
        $this->assertFalse($income->lender->moneyPlace->primaryPermanent);
        $this->assertFalse($income->lender->moneyPlace->primaryHours);
    });
});

it('can set a lender field null', function () {
    $income = Income::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'covidWfh' => false,
                'primaryPermanent' => true,
                'primaryHours' => true,
                'previousIndustry' => Industry::bankingFinancialServices(),
                'primaryIndustry' => Industry::administrationOfficeSupport(),
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderIncome::class, $income->lender);

    EnumAssertions::assertSameEnum(Industry::administrationOfficeSupport(), $income->lender->moneyPlace->primaryIndustry);

    $income->lender->moneyPlace->primaryIndustry = null;

    $this->assertNull($income->lender->moneyPlace->primaryIndustry);

    $income->save();

    $this->assertNull($income->lender->moneyPlace->primaryIndustry);
});

it('can persist a lender field as null', function () {
    $income = Income::factory()->create([
        'lender' => [
            'moneyPlace' => [
                'covidWfh' => false,
                'primaryPermanent' => true,
                'primaryHours' => true,
                'previousIndustry' => Industry::bankingFinancialServices(),
                'primaryIndustry' => Industry::administrationOfficeSupport(),
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderIncome::class, $income->lender);

    $income->update([
        'lender' => null,
    ]);

    $this->assertInstanceOf(Lenderincome::class, $income->lender);
    $this->assertNull($income->lender->moneyPlace->covidWfh);
    $this->assertNull($income->lender->moneyPlace->primaryPermanent);
    $this->assertNull($income->lender->moneyPlace->primaryHours);
    $this->assertNull($income->lender->moneyPlace->primaryIndustry);
    $this->assertNull($income->lender->moneyPlace->previousIndustry);
});
