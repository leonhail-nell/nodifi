<?php

declare(strict_types=1);

use App\Insights\Data\AddressInsight;
use App\Insights\Enums\CurrentPrevious;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Insights\Jobs\PublishInsight;
use App\Insights\Processors\EquifaxAddressInsightsProcessor;
use App\Insights\Processors\EquifaxCreditScoreInsightsProcessor;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Insight;
use App\Nodifi\Enum\Values\State;
use Tests\Concerns\AssertsInsightProcessors;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, AssertsInsightProcessors::class, HasPayloads::class);

describe(class_basename(PublishInsight::class), function () {
    it('publishes insights', function () {
        $this->availableInsightProcessors(EquifaxAddressInsightsProcessor::class);

        $application = Application::factory()
            ->create();

        $equifaxReport = EquifaxReport::factory()
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
            ]);

        PublishInsight::dispatch(
            toApplication: $application,
            from: DataSource::Equifax,
            for: InsightType::Address,
            with: $equifaxReport,
        );

        expect($application->insights)
            ->toHaveCount(3)
            ->sequence(
                $this->assertAddressInsight(new AddressInsight(
                    unitNumber: '41',
                    streetNumber: '121',
                    streetName: 'HUNSTMANA',
                    streetType: 'CRES',
                    suburb: 'PYRMONT',
                    state: State::newSouthWales(),
                    postcode: '2009',
                    countryCode: 'AUS',
                    type: CurrentPrevious::Current,
                    firstReportedAt: Date::createFromDate(2014, 12, 2),
                    lastReportedAt: Date::createFromDate(2014, 12, 2),
                )),
                $this->assertAddressInsight(new AddressInsight(
                    unitNumber: 'L',
                    streetNumber: '90',
                    streetName: 'ARTHUR',
                    streetType: 'ST',
                    suburb: 'NORTH SYDNEY',
                    state: State::newSouthWales(),
                    postcode: '2055',
                    countryCode: 'AUS',
                    type: CurrentPrevious::Previous,
                    firstReportedAt: Date::createFromDate(2001, 6, 15),
                    lastReportedAt: Date::createFromDate(2014, 9, 25),
                )),
                $this->assertAddressInsight(new AddressInsight(
                    unitNumber: '1',
                    streetNumber: '8',
                    streetName: 'BIRCHGROVE',
                    streetType: 'AVE',
                    suburb: 'CANLEY HEIGHTS',
                    state: State::newSouthWales(),
                    postcode: '2166',
                    countryCode: 'AUS',
                    type: CurrentPrevious::Previous,
                    firstReportedAt: Date::createFromDate(2014, 6, 11),
                    lastReportedAt: Date::createFromDate(2014, 8, 29),
                )),
            );
    });

    it('replaces existing insights', function () {
        $this->availableInsightProcessors(EquifaxAddressInsightsProcessor::class);

        $application = Application::factory()
            ->create();

        $application->insights()->saveMany([
            Insight::factory()
                ->fromEquifax()
                ->asAddress(new AddressInsight(
                    property: null,
                    unitNumber: '1',
                    streetNumber: '20A',
                    streetName: 'Marion',
                    streetType: 'Road',
                    suburb: 'Netley',
                    state: State::southAustralia(),
                    postcode: '5037',
                    countryCode: 'AU',
                    type: CurrentPrevious::Previous,
                    firstReportedAt: Date::createFromDate(2023, 1, 1),
                    lastReportedAt: Date::createFromDate(2024, 8, 1),
                ))->make(),

            Insight::factory()
                ->fromEquifax()
                ->asAddress(new AddressInsight(
                    property: null,
                    unitNumber: null,
                    streetNumber: '5/151',
                    streetName: 'Pirie',
                    streetType: 'Street',
                    suburb: 'Adelaide',
                    state: State::southAustralia(),
                    postcode: '5000',
                    countryCode: 'AU',
                    type: CurrentPrevious::Current,
                    firstReportedAt: Date::createFromDate(2024, 8, 2),
                    lastReportedAt: Date::createFromDate(2024, 8, 2),
                ))->make(),
        ]);

        $equifaxReport = EquifaxReport::factory()
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
            ]);

        PublishInsight::dispatch(
            toApplication: $application,
            from: DataSource::Equifax,
            for: InsightType::Address,
            with: $equifaxReport,
        );

        expect($application->insights)
            ->toHaveCount(3)
            ->sequence(
                $this->assertAddressInsight(new AddressInsight(
                    unitNumber: '41',
                    streetNumber: '121',
                    streetName: 'HUNSTMANA',
                    streetType: 'CRES',
                    suburb: 'PYRMONT',
                    state: State::newSouthWales(),
                    postcode: '2009',
                    countryCode: 'AUS',
                    type: CurrentPrevious::Current,
                    firstReportedAt: Date::createFromDate(2014, 12, 2),
                    lastReportedAt: Date::createFromDate(2014, 12, 2),
                )),
                $this->assertAddressInsight(new AddressInsight(
                    unitNumber: 'L',
                    streetNumber: '90',
                    streetName: 'ARTHUR',
                    streetType: 'ST',
                    suburb: 'NORTH SYDNEY',
                    state: State::newSouthWales(),
                    postcode: '2055',
                    countryCode: 'AUS',
                    type: CurrentPrevious::Previous,
                    firstReportedAt: Date::createFromDate(2001, 6, 15),
                    lastReportedAt: Date::createFromDate(2014, 9, 25),
                )),
                $this->assertAddressInsight(new AddressInsight(
                    unitNumber: '1',
                    streetNumber: '8',
                    streetName: 'BIRCHGROVE',
                    streetType: 'AVE',
                    suburb: 'CANLEY HEIGHTS',
                    state: State::newSouthWales(),
                    postcode: '2166',
                    countryCode: 'AUS',
                    type: CurrentPrevious::Previous,
                    firstReportedAt: Date::createFromDate(2014, 6, 11),
                    lastReportedAt: Date::createFromDate(2014, 8, 29),
                )),
            );
    });

    it('marks insights as having been applied automatically', function () {
        $this->availableInsightProcessors(EquifaxCreditScoreInsightsProcessor::class);

        $application = Application::factory()
            ->create();

        $equifaxReport = EquifaxReport::factory()
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-various-score-types-response'),
            ]);

        PublishInsight::dispatch(
            toApplication: $application,
            from: DataSource::Equifax,
            for: InsightType::CreditScore,
            with: $equifaxReport,
        );

        expect($application->insights->every(fn ($insight) => $insight->is_applied))->toBeTrue();
    });
});
