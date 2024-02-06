<?php

declare(strict_types=1);

use App\DataTransferObjects\Lender\Income as LenderIncome;
use App\Lenders\Integrations\Pepper\Enum\Commercial\IndustryType;
use App\Models\Application\Income;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('handles null lender field', function () {
    $income = Income::factory()->create([
        'nature_of_business' => null,
        'lender' => null,
    ]);

    $this->assertNull($income->lender->pepper->industry);
    $this->assertNull($income->lender->pepper->mainBusinessActivity);
    $this->assertNull($income->lender->pepper->previousIndustry);
});

it('can access lender field data', function () {
    $income = Income::factory()->make([
        'nature_of_business' => 'testing things',
        'lender' => [
            'pepper' => [
                'industry' => IndustryType::FinancialAndInsuranceServices->value,
                'previousIndustry' => IndustryType::AccommodationAndFoodServices->value,
            ],
        ],
    ]);

    $this->assertSame('testing things', $income->lender->pepper->mainBusinessActivity);

    expect($income->lender->pepper->industry)->toBe(IndustryType::FinancialAndInsuranceServices);
    expect($income->lender->pepper->previousIndustry)->toBe(IndustryType::AccommodationAndFoodServices);
    expect($income->lender->pepper->toArray())->toMatchSnapshot();
});

it('can update lender field data', function () {

    $income = Income::factory()->create([
        'nature_of_business' => 'testing things',
        'lender' => [
            'pepper' => [
                'industry' => IndustryType::FinancialAndInsuranceServices->value,
                'previousIndustry' => IndustryType::AccommodationAndFoodServices->value,
            ],
        ],
    ]);

    $income->nature_of_business = 'testing different things';
    $income->lender->pepper->industry = IndustryType::Mining;
    $income->lender->pepper->previousIndustry = IndustryType::Manufacturing;

    expect($income->lender->pepper->industry)->toBe(IndustryType::Mining);
    expect($income->lender->pepper->previousIndustry)->toBe(IndustryType::Manufacturing);

    $this->assertSame('testing different things', $income->lender->pepper->mainBusinessActivity);

    $income->save();

    expect($income->lender->pepper->industry)->toBe(IndustryType::Mining);
    expect($income->lender->pepper->previousIndustry)->toBe(IndustryType::Manufacturing);

    $this->assertSame('testing different things', $income->fresh()->lender->pepper->mainBusinessActivity);
});

it('can set a lender field null', function () {
    $income = Income::factory()->create([
        'nature_of_business' => 'testing things',
        'lender' => [
            'pepper' => [
                'industry' => IndustryType::FinancialAndInsuranceServices->value,
                'previousIndustry' => IndustryType::AccommodationAndFoodServices->value,
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderIncome::class, $income->lender);

    expect($income->lender->pepper->industry)->toBe(IndustryType::FinancialAndInsuranceServices);
    expect($income->lender->pepper->previousIndustry)->toBe(IndustryType::AccommodationAndFoodServices);

    $income->lender->pepper->industry = null;
    $income->lender->pepper->previousIndustry = null;

    $this->assertNull($income->lender->pepper->industry);
    $this->assertNull($income->lender->pepper->previousIndustry);

    $income->save();

    $this->assertNull($income->lender->pepper->industry);
    $this->assertNull($income->lender->pepper->previousIndustry);
});

it('can persist a lender field as null', function () {
    $income = Income::factory()->create([
        'nature_of_business' => 'testing things',
        'lender' => [
            'pepper' => [
                'industry' => IndustryType::FinancialAndInsuranceServices->value,
                'previousIndustry' => IndustryType::AccommodationAndFoodServices->value,
            ],
        ],
    ]);

    $this->assertInstanceOf(LenderIncome::class, $income->lender);

    $income->update([
        'nature_of_business' => null,
        'lender' => null,
    ]);

    $this->assertInstanceOf(LenderIncome::class, $income->lender);
    $this->assertNull($income->lender->pepper->industry);
    $this->assertNull($income->lender->pepper->mainBusinessActivity);
    $this->assertNull($income->lender->pepper->previousIndustry);
});
