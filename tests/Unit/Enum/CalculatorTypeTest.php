<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(CalculatorType::class, function () {
    it('resolves applicant types for a given calculator', function (CalculatorType $type, array $expectation) {
        expect($type->applicantTypes())->toMatchArray($expectation);
    })->with([
        'Business activity statement' => [
            CalculatorType::BusinessActivityStatement,
            [Business::class],
        ],
        'Financial scorecard' => [
            CalculatorType::FinancialScorecard,
            [Business::class],
        ],
        'Statement of position' => [
            CalculatorType::StatementOfPosition,
            [Business::class, Person::class],
        ],
        'Business plan' => [
            CalculatorType::BusinessPlan,
            [Business::class],
        ],
        'Property development funding worksheet' => [
            CalculatorType::PropertyDevelopmentFundingWorksheet,
            [Business::class],
        ],
        'Weighted average lease expiry' => [
            CalculatorType::WeightedAverageLeaseExpiry,
            [Business::class],
        ],
        'Tenancy schedule' => [
            CalculatorType::TenancySchedule,
            [Business::class],
        ],
    ]);
});
