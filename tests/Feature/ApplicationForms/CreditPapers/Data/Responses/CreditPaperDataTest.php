<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\CreditPapers\Data\Responses\BusinessDetailsData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BusinessDetailsBusinessData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\FeasibilityCalculatorData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\PeopleDetailsUserData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\ApplicationForms\CreditPapers\Data\Responses\PeopleDetailsData;
use App\Data\CreditPapers;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\CreditPaper;
use App\Models\Application\Person;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\DataCollection;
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
            ->generatedAt->toBeNull()
            ->updatedAt->timestamp->toBe(Date::now()->timestamp)
            ->createdAt->timestamp->toBe(Date::now()->timestamp);
    });
});

describe(BusinessDetailsData::class, function () {
    it('resolves from a business object and credit paper', function () {
        Business::factory()->create([
            'id' => '1234',
            'business_legal_name' => null,
            'registered_business_name' => 'Test Business',
        ]);

        expect(BusinessDetailsBusinessData::from(
            new CreditPapers\BusinessData(
                id: '1234',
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

describe(PeopleDetailsData::class, function () {
    it('resolves from a person object and credit paper', function () {
        Person::factory()->create([
            'id' => '1234',
            'first_name' => 'Soap',
            'middle_name' => null,
            'last_name' => 'McTavish',
        ]);

        expect(PeopleDetailsUserData::from(
            new CreditPapers\PersonData(
                id: '1234',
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

describe(FeasibilityCalculatorData::class, function () {
    it('resolves from a calculator', function () {
        expect(
            FeasibilityCalculatorData::from(
                Calculator::factory()->create([
                    'id' => '1234',
                ]),
                new CreditPapers\FeasibilityData(
                    id: 'not used',
                    calculators: CreditPapers\CalculatorData::collect([
                        new CreditPapers\CalculatorData(
                            id: '1234',
                            enabled: true,
                        ),
                    ], DataCollection::class)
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
            FeasibilityCalculatorData::from(
                Calculator::factory()->create([
                    'id' => '1234',
                    'input' => null,
                ]),
                new CreditPapers\FeasibilityData(
                    id: 'not used',
                    calculators: CreditPapers\CalculatorData::collect([
                        new CreditPapers\CalculatorData(
                            id: '1234',
                            enabled: true
                        ),
                    ], DataCollection::class)
                ),
            )
        )
            ->id->toBe('1234')
            ->name->toBe('Business Activity Statement')
            ->description->toBe('')
            ->createdAt->timestamp->toBe(Date::now()->timestamp)
            ->enabled->toBeTrue();
    });
});
