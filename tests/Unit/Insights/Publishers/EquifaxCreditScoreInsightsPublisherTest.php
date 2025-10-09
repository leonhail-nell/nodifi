<?php

declare(strict_types=1);

use App\Enums\CreditScoreType;
use App\Features\ApplicationInsights;
use App\Insights\Data\CreditScoreInsight;
use App\Insights\Publishers\EquifaxCreditScoreInsightsPublisher;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Insight;
use Tests\Concerns\AssertsInsightPublishers;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, HasPayloads::class, AssertsInsightPublishers::class);

it('throws if there is no equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => null,
        ]);

    expect(fn () => new EquifaxCreditScoreInsightsPublisher()->extract($equifaxReport))
        ->toThrow(RuntimeException::class);
});

it('can create credit score insights from an equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
        ]);

    $result = new EquifaxCreditScoreInsightsPublisher()->extract($equifaxReport);

    expect($result)
        ->toBeCollection()
        ->toBeEmpty();
})->note('The fixture does not contain a valid score card id but this test is included for completeness.');

it('can create credit score insights from an equifax response with scorecard mapping', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-various-score-types-response'),
        ]);

    expect(new EquifaxCreditScoreInsightsPublisher()->extract($equifaxReport))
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

it('updates credit score fields on a person', function (string $scoreField, CreditScoreType $scoreType) {
    $application = Application::factory()
        ->owned()
        ->consumerIndividual()
        ->create();

    Feature::for($application->owner)->activate(ApplicationInsights::class);

    $applicant = $application->primaryApplicant();

    $applicant
        ->insights()
        ->saveMany([
            $insight = Insight::factory()
                ->onApplication($application)
                ->fromEquifax()
                ->asCreditScore(new CreditScoreInsight(
                    type: $scoreType,
                    score: 600,
                ))
                ->make(),
        ]);

    new EquifaxCreditScoreInsightsPublisher()->apply($insight);

    expect($applicant->refresh()->$scoreField)->toBe(600);
})->with([
    'comprehensive' => ['comprehensive_credit_score', CreditScoreType::Comprehensive],
    'negative data' => ['negative_data_score', CreditScoreType::NegativeData],
    'one' => ['one_score', CreditScoreType::One],
    'one point one' => ['one_to_one_score', CreditScoreType::OnePointOne],
]);
