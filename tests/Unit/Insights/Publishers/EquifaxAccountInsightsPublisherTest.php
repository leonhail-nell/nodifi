<?php

declare(strict_types=1);

use App\Insights\Data\AccountInsight;
use App\Insights\Publishers\EquifaxAccountInsightsPublisher;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Enum\Kinds\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Money\Money;
use Tests\Concerns\AssertsInsightPublishers;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(TestCase::class, HasPayloads::class, AssertsInsightPublishers::class);

it('throws if there is no equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => null,
        ]);

    expect(fn () => new EquifaxAccountInsightsPublisher()->extract($equifaxReport))
        ->toThrow(RuntimeException::class);
});

it('can create account insights from an equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
        ]);

    $result = new EquifaxAccountInsightsPublisher()->extract($equifaxReport);

    expect($result)
        ->toBeCollection()
        ->sequence(
            $this->assertAccountInsight(new AccountInsight(
                liability: Liability::creditCard(),
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'AGC TEST P/L',
                amount: Money::make(5_000.00),
            )),
            $this->assertAccountInsight(new AccountInsight(
                liability: Liability::unsecuredPersonalLoan(),
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'BLUEDIO',
                amount: Money::make(12_000.00),
            )),
            $this->assertAccountInsight(new AccountInsight(
                liability: null,
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'AGC TEST P/L',
                amount: null,
            )),
            $this->assertAccountInsight(new AccountInsight(
                liability: Liability::carLoan(),
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'ITIG TCPIP 003 ACTIVE BRANCH',
                amount: null,
            )),
            $this->assertAccountInsight(new AccountInsight(
                liability: Liability::unsecuredPersonalLoan(),
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'AGC TEST P/L',
                amount: null,
            )),
            $this->assertAccountInsight(new AccountInsight(
                liability: null,
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'AGC LIMITED',
                amount: null,
            ))
        );
});

it('does not create insights for non AUD currencies', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-non-aud-account'),
        ]);

    $result = new EquifaxAccountInsightsPublisher()->extract($equifaxReport);

    expect($result)
        ->toBeCollection()
        ->toHaveCount(1)
        ->sequence(
            $this->assertAccountInsight(new AccountInsight(
                liability: Liability::creditCard(),
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'AGC TEST P/L',
                amount: Money::make(5_000.00),
            ))
        );
});
