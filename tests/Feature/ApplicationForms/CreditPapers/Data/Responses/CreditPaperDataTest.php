<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport\BusinessData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport\CalculatorData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport\CreditPaperReportData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport\FeasibilityData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport\PersonData;
use App\Data\CreditPapers;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CreditPaper;
use App\Models\Application\Person;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('ApplicationForms');

beforeEach(function () {
    Date::setTestNow('2023-01-01');
});

describe(CreditPaperData::class, function () {
    it('computes values from credit report data', function () {
        $this->seed(CommercialLendingSeeder::class);

        $paper = CreditPaper::first();

        expect(CreditPaperData::from($paper))
            ->toBeInstanceOf(CreditPaperData::class)
            ->id->toBe($paper->id)
            ->name->toBe('Proposal for increasing overdraft facility.')
            ->isDraft->toBeTrue()
            ->reportData->toBeInstanceOf(CreditPaperReportData::class)
            ->generatedAt->toBeNull()
            ->updatedAt->timestamp->toBe(Date::now()->timestamp)
            ->createdAt->timestamp->toBe(Date::now()->timestamp);
    });
});

describe(BusinessData::class, function () {
    it('resolves from a business object and credit paper', function () {
        expect(BusinessData::from(
            Business::factory()->create([
                'id' => '1234',
                'business_legal_name' => null,
                'registered_business_name' => 'Test Business',
            ]),
            new CreditPapers\BusinessData(
                id: 'not used',
                details: true,
                financialScorecard: false,
                financialAnalysis: false,
            )
        ))
            ->id->toBe('1234')
            ->name->toBe('Test Business')
            ->details->toBeTrue()
            ->financialScorecard->toBeFalse()
            ->financialAnalysis->toBeFalse();
    });
});

describe(PersonData::class, function () {
    it('resolves from a person object and credit paper', function () {
        expect(PersonData::from(
            Person::factory()->create([
                'id' => '1234',
                'first_name' => 'Soap',
                'middle_name' => null,
                'last_name' => 'McTavish',
            ]),
            new CreditPapers\PersonData(
                id: 'not used',
                personalDetails: true,
                idInformation: false,
                creditInformation: true,
                addressHistory: false,
                assetsAndLiabilities: true,
                generalExpenses: false
            )
        ))
            ->id->toBe('1234')
            ->name->toBe('Soap McTavish')
            ->personalDetails->toBeTrue()
            ->idInformation->toBeFalse()
            ->creditInformation->toBeTrue()
            ->addressHistory->toBeFalse()
            ->assetsAndLiabilities->toBeTrue()
            ->generalExpenses->toBeFalse();
    });
});

describe(FeasibilityData::class, function () {
    it('resolves from business', function () {
        expect(
            FeasibilityData::from(
                Business::factory()
                    ->hasAttached($calc1 = Calculator::factory()->create())
                    ->hasAttached($calc2 = Calculator::factory()->create())
                    ->create([
                        'id' => '1234',
                        'business_legal_name' => null,
                        'registered_business_name' => 'Test Business',
                    ]),
                new CreditPapers\FeasibilityData(
                    id: 'not used',
                    calculators: CreditPapers\CalculatorData::collection([
                        new CreditPapers\CalculatorData($calc1->id),
                        new CreditPapers\CalculatorData($calc2->id),
                    ])
                )
            )
        )
            ->id->toBe('1234')
            ->name->toBe('Test Business')
            ->calculators->toHaveCount(2);
    });

    it('resolves feasibility from business', function () {
        expect(
            FeasibilityData::from(
                Person::factory()
                    ->hasAttached($calc1 = Calculator::factory()->create())
                    ->hasAttached($calc2 = Calculator::factory()->create())
                    ->create([
                        'id' => '1234',
                        'first_name' => 'Soap',
                        'middle_name' => null,
                        'last_name' => 'McTavish',
                    ]),
                new CreditPapers\FeasibilityData(
                    id: 'not used',
                    calculators: CreditPapers\CalculatorData::collection([
                        new CreditPapers\CalculatorData($calc1->id),
                        new CreditPapers\CalculatorData($calc2->id),
                    ])
                )
            )
        )
            ->id->toBe('1234')
            ->name->toBe('Soap McTavish')
            ->calculators->toHaveCount(2);
    });

    it('handles a missing calculator', function () {
        expect(
            FeasibilityData::from(
                Person::factory()
                    ->hasAttached($calc1 = Calculator::factory()->create())
                    ->create([
                        'id' => '1234',
                        'first_name' => 'Soap',
                        'middle_name' => null,
                        'last_name' => 'McTavish',
                    ]),
                new CreditPapers\FeasibilityData(
                    id: 'not used',
                    calculators: CreditPapers\CalculatorData::collection([
                        new CreditPapers\CalculatorData($calc1->id),
                        new CreditPapers\CalculatorData('uh oh'),
                    ])
                )
            )
        )
            ->id->toBe('1234')
            ->name->toBe('Soap McTavish')
            ->calculators->toHaveCount(1);
    });
});

describe(CalculatorData::class, function () {
    it('resolves from a calculator', function () {
        expect(
            CalculatorData::from(
                Calculator::factory()->create([
                    'id' => '1234',
                ]),
                new CreditPapers\CalculatorData(
                    id: 'not used',
                    enabled: true
                )
            )
        )
            ->id->toBe('1234')
            ->name->toBe('Business Activity Statement')
            ->description->toBe("This is a test of the ship's navigation computer.")
            ->createdAt->timestamp->toBe(Date::now()->timestamp)
            ->enabled->toBeTrue();
    });

    it('resolves a calculator without a description', function () {
        expect(
            CalculatorData::from(
                Calculator::factory()->create([
                    'id' => '1234',
                    'input' => null,
                ]),
                new CreditPapers\CalculatorData(
                    id: 'not used',
                    enabled: true
                )
            )
        )
            ->id->toBe('1234')
            ->name->toBe('Business Activity Statement')
            ->description->toBe('')
            ->createdAt->timestamp->toBe(Date::now()->timestamp)
            ->enabled->toBeTrue();
    });
});
