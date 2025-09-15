<?php

declare(strict_types=1);

use App\Insights\Actions\PublishInsights;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Insights\Jobs\PublishInsight;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    Queue::fake();

    $this->application = Application::factory()->create();
    $this->equifaxReport = EquifaxReport::factory()->create();

    $this->publishInsights = app(PublishInsights::class);
});

describe(class_basename(PublishInsights::class), function () {
    it('can publish multiple insights', function () {
        $this->publishInsights->__invoke(
            toApplication: $this->application,
            from: DataSource::Equifax,
            for: collect([InsightType::Address, InsightType::Employment]),
            with: $this->equifaxReport
        );

        Queue::assertPushed(PublishInsight::class, 2);
    });

    it('will remove duplicate insights', function () {
        $this->publishInsights->__invoke(
            toApplication: $this->application,
            from: DataSource::Equifax,
            for: collect([InsightType::Address, InsightType::Address]),
            with: $this->equifaxReport
        );

        Queue::assertPushed(PublishInsight::class, 1);
    });
});
