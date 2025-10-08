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

    $this->application = Application::factory()
        ->consumerIndividual()
        ->create();

    $this->equifaxReport = EquifaxReport::factory()->create();

    $this->person = $this->application->getPrimaryPerson();

    $this->publishInsights = app(PublishInsights::class);
});

describe(class_basename(PublishInsights::class), function () {
    it('can publish multiple insights', function () {
        $this->publishInsights->__invoke(
            to: $this->person,
            from: DataSource::Equifax,
            for: collect([InsightType::Address, InsightType::Employment]),
            withDataFrom: $this->equifaxReport
        );

        Queue::assertPushed(PublishInsight::class, 2);
    });

    it('will remove duplicate insights', function () {
        $this->publishInsights->__invoke(
            to: $this->person,
            from: DataSource::Equifax,
            for: collect([InsightType::Address, InsightType::Address]),
            withDataFrom: $this->equifaxReport
        );

        Queue::assertPushed(PublishInsight::class, 1);
    });

    it('fails if the entity does not have an application', function () {
        $this->person->application()->dissociate();

        expect(fn () => $this->publishInsights->__invoke(
            to: $this->person,
            from: DataSource::Equifax,
            for: collect([InsightType::Address, InsightType::Address]),
            withDataFrom: $this->equifaxReport
        ))->toThrow(InvalidArgumentException::class);
    });
});
