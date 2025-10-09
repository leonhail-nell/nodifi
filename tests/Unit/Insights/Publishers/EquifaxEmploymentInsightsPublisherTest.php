<?php

declare(strict_types=1);

use App\Insights\Data\EmploymentInsight;
use App\Insights\Enums\CurrentPrevious;
use App\Insights\Publishers\EquifaxEmploymentInsightsPublisher;
use App\Models\Application\EquifaxReport;
use Tests\Concerns\AssertsInsightPublishers;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(TestCase::class, HasPayloads::class, AssertsInsightPublishers::class);

it('throws if there is no equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => null,
        ]);

    expect(fn () => new EquifaxEmploymentInsightsPublisher()->extract($equifaxReport))
        ->toThrow(RuntimeException::class);
});

it('can create employment insights from an equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
        ]);

    $result = new EquifaxEmploymentInsightsPublisher()->extract($equifaxReport);

    expect($result)
        ->toBeCollection()
        ->sequence(
            $this->assertEmploymentInsight(new EmploymentInsight(
                name: 'DATA FISH PTY LTD',
                occupation: null,
                status: CurrentPrevious::Current,
                firstReportedAt: Date::createFromDate(2014, 8, 25),
                lastReportedAt: Date::createFromDate(2014, 8, 25),
            ))
        );
});
