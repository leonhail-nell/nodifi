<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Insights\Contracts\InsightPublisher;
use App\Insights\Data\AccountInsight;
use App\Insights\Data\AddressInsight;
use App\Insights\Data\CreditScoreInsight;
use App\Insights\Data\DriversLicenceInsight;
use App\Insights\Data\EmploymentInsight;
use App\Models\Application as Models;
use App\Providers\InsightsServiceProvider;

trait AssertsInsightPublishers
{
    /**
     * @param  class-string<InsightPublisher>  $insightPublisher
     */
    public function availableInsightPublisher(string $insightPublisher): void
    {
        $this->app->bind(InsightsServiceProvider::INSIGHT_PUBLISHERS_TAG, $insightPublisher);
    }

    public function assertAddressInsight(AddressInsight $addressInsight): callable
    {
        return function ($expectation) use ($addressInsight) {
            $value = $expectation->value instanceof Models\Insight
                ? $expectation->value->asAddress()
                : $expectation->value;

            expect($value)
                ->property->toBe($addressInsight->property)
                ->unitNumber->toBe($addressInsight->unitNumber)
                ->streetNumber->toBe($addressInsight->streetNumber)
                ->streetName->toBe($addressInsight->streetName)
                ->streetType->toBe($addressInsight->streetType)
                ->suburb->toBe($addressInsight->suburb)
                ->state->toBe($addressInsight->state)
                ->postcode->toBe($addressInsight->postcode)
                ->countryCode->toBe($addressInsight->countryCode)
                ->type->toBe($addressInsight->type)
                ->firstReportedAt?->format('Y-m-d')->toEqual($addressInsight->firstReportedAt?->format('Y-m-d'))
                ->lastReportedAt?->format('Y-m-d')->toEqual($addressInsight->lastReportedAt?->format('Y-m-d'));
        };
    }

    public function assertDriversLicenceInsight(DriversLicenceInsight $driversLicenceInsight): callable
    {
        return function ($expectation) use ($driversLicenceInsight) {
            $value = $expectation->value instanceof Models\Insight
                ? $expectation->value->asDriversLicence()
                : $expectation->value;

            expect($value)
                ->number->toBe($driversLicenceInsight->number)
                ->state->toBe($driversLicenceInsight->state)
                ->cardNumber->toBe($driversLicenceInsight->cardNumber)
                ->when(filled($value->dateOfExpiry), fn () => expect($value->dateOfExpiry->format('Y-m-d'))->toEqual($driversLicenceInsight->dateOfExpiry?->format('Y-m-d')))
                ->when(filled($value->firstReportedAt), fn () => expect($value->firstReportedAt->format('Y-m-d'))->toEqual($driversLicenceInsight->firstReportedAt?->format('Y-m-d')))
                ->when(filled($value->lastReportedAt), fn () => expect($value->lastReportedAt->format('Y-m-d'))->toEqual($driversLicenceInsight->lastReportedAt?->format('Y-m-d')));
        };
    }

    public function assertAccountInsight(AccountInsight $accountInsight): callable
    {
        return function ($expectation) use ($accountInsight) {
            $value = $expectation->value instanceof Models\Insight
                ? $expectation->value->asAccount()
                : $expectation->value;

            expect($value)
                ->liability->toBe($accountInsight->liability)
                ->financialInstitution->toBe($accountInsight->financialInstitution)
                ->otherFinancialInstitution->toBe($accountInsight->otherFinancialInstitution)
                ->amount->toEqual($accountInsight->amount);
        };
    }

    public function assertEmploymentInsight(EmploymentInsight $employmentInsight): callable
    {
        return function ($expectation) use ($employmentInsight) {
            $value = $expectation->value instanceof Models\Insight
                ? $expectation->value->asEmployment()
                : $expectation->value;

            expect($value)
                ->name->toBe($employmentInsight->name)
                ->occupation->toBe($employmentInsight->occupation)
                ->status->toBe($employmentInsight->status)
                ->when(filled($value->firstReportedAt), fn () => expect($value->firstReportedAt->format('Y-m-d'))->toEqual($employmentInsight->firstReportedAt?->format('Y-m-d')))
                ->when(filled($value->lastReportedAt), fn () => expect($value->lastReportedAt->format('Y-m-d'))->toEqual($employmentInsight->lastReportedAt?->format('Y-m-d')));
        };
    }

    public function assertCreditScoreInsight(CreditScoreInsight $creditScoreInsight): callable
    {
        return function ($expectation) use ($creditScoreInsight) {
            $value = $expectation->value instanceof Models\Insight
                ? $expectation->value->asCreditScore()
                : $expectation->value;

            expect($value)
                ->type->toBe($creditScoreInsight->type)
                ->score->toBe($creditScoreInsight->score);
        };
    }
}
