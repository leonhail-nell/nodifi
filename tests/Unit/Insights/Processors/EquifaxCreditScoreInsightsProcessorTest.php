<?php

declare(strict_types=1);

use App\Enums\CreditScoreType;
use App\Insights\Data\CreditScoreInsight;
use App\Insights\Processors\EquifaxCreditScoreInsightsProcessor;
use App\Models\Application\EquifaxReport;
use Tests\Concerns\AssertsInsightProcessors;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(TestCase::class, HasPayloads::class, AssertsInsightProcessors::class);

it('throws if there is no equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => null,
        ]);

    expect(fn () => new EquifaxCreditScoreInsightsProcessor()->process($equifaxReport))
        ->toThrow(RuntimeException::class);
});

it('can create credit score insights from an equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
        ]);

    $result = new EquifaxCreditScoreInsightsProcessor()->process($equifaxReport);

    expect($result)
        ->toBeCollection()
        ->toBeEmpty();
})->note('The fixture does not contain a valid score card id but this test is included for completeness.');

it('can create credit score insights from an equifax response with scorecard mapping', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-various-score-types-response'),
        ]);

    expect(new EquifaxCreditScoreInsightsProcessor()->process($equifaxReport))
        ->toBeCollection()
        ->toHaveCount(8)
        ->sequence(
            $this->assertCreditScoreInsight(new CreditScoreInsight(
                type: CreditScoreType::Comprehensive,
                score: 600,
            )),
            $this->assertCreditScoreInsight(new CreditScoreInsight(
                type: CreditScoreType::Comprehensive,
                score: 610,
            )),
            $this->assertCreditScoreInsight(new CreditScoreInsight(
                type: CreditScoreType::One,
                score: 700,
            )),
            $this->assertCreditScoreInsight(new CreditScoreInsight(
                type: CreditScoreType::One,
                score: 710,
            )),
            $this->assertCreditScoreInsight(new CreditScoreInsight(
                type: CreditScoreType::NegativeData,
                score: 800,
            )),
            $this->assertCreditScoreInsight(new CreditScoreInsight(
                type: CreditScoreType::NegativeData,
                score: 810,
            )),
            $this->assertCreditScoreInsight(new CreditScoreInsight(
                type: CreditScoreType::OnePointOne,
                score: 900,
            )),
            $this->assertCreditScoreInsight(new CreditScoreInsight(
                type: CreditScoreType::OnePointOne,
                score: 910,
            )),
        );
});
