<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Insights\Data\AddressInsight;
use App\Models\Application as Models;
use App\Providers\InsightsServiceProvider;

trait AssertsInsightProcessors
{
    /**
     * @param  class-string<\App\Insights\Contracts\InsightProcessor>  ...$insightProcessor
     */
    public function availableInsightProcessors(string ...$insightProcessor): void
    {
        $this->app->tag($insightProcessor, InsightsServiceProvider::INSIGHT_PROCESSORS_TAG);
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
}
