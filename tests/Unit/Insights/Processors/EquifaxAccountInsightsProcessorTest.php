<?php

declare(strict_types=1);

use App\Insights\Data\AccountInsight;
use App\Insights\Processors\EquifaxAccountInsightsProcessor;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Enum\Kinds\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use Tests\Concerns\AssertsInsightProcessors;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(TestCase::class, HasPayloads::class, AssertsInsightProcessors::class);

it('throws if there is no equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => null,
        ]);

    expect(fn () => new EquifaxAccountInsightsProcessor()->process($equifaxReport))
        ->toThrow(RuntimeException::class);
});

it('can create account insights from an equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
        ]);

    $result = new EquifaxAccountInsightsProcessor()->process($equifaxReport);

    expect($result)
        ->toBeCollection()
        ->sequence(
            $this->assertAccountInsight(new AccountInsight(
                liability: Liability::creditCard(),
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'AGC TEST P/L',
                amount: 5_000.00,
                currencyCode: 'AUD',
            )),
            $this->assertAccountInsight(new AccountInsight(
                liability: Liability::unsecuredPersonalLoan(),
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'BLUEDIO',
                amount: 12_000.00,
                currencyCode: 'AUD',
            )),
            $this->assertAccountInsight(new AccountInsight(
                liability: null,
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'AGC TEST P/L',
                amount: null,
                currencyCode: null,
            )),
            $this->assertAccountInsight(new AccountInsight(
                liability: Liability::carLoan(),
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'ITIG TCPIP 003 ACTIVE BRANCH',
                amount: null,
                currencyCode: null,
            )),
            $this->assertAccountInsight(new AccountInsight(
                liability: Liability::unsecuredPersonalLoan(),
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'AGC TEST P/L',
                amount: null,
                currencyCode: null,
            )),
            $this->assertAccountInsight(new AccountInsight(
                liability: null,
                financialInstitution: FinancialInstitution::other(),
                otherFinancialInstitution: 'AGC LIMITED',
                amount: null,
                currencyCode: null,
            ))
        );
});
