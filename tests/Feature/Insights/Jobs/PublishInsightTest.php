<?php

declare(strict_types=1);

use App\Features\ApplicationInsights;
use App\Insights\Data\AddressInsight;
use App\Insights\Enums\CurrentPrevious;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Insights\Jobs\PublishInsight;
use App\Insights\Publishers\EquifaxAddressInsightsPublisher;
use App\Insights\Publishers\EquifaxCreditScoreInsightsPublisher;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Insight;
use App\Nodifi\Enum\Values\State;
use Tests\Concerns\AssertsInsightPublishers;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, AssertsInsightPublishers::class, HasPayloads::class);

describe(class_basename(PublishInsight::class), function () {
    it('publishes insights', function () {
        $this->availableInsightPublisher(EquifaxAddressInsightsPublisher::class);

        $application = Application::factory()
            ->consumerIndividual()
            ->create();

        $equifaxReport = EquifaxReport::factory()
            ->withParent($person = $application->getPrimaryPerson())
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
            ]);

        PublishInsight::dispatch(
            to: $person,
            from: DataSource::Equifax,
            for: InsightType::Address,
            withDataFrom: $equifaxReport,
        );

        expect($application->insights)
            ->toHaveCount(3)
            ->and($person->insights)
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
        $this->availableInsightPublisher(EquifaxAddressInsightsPublisher::class);

        $application = Application::factory()
            ->consumerIndividual()
            ->create();

        $person = $application->getPrimaryPerson();

        $person->insights()->saveMany([
            Insight::factory()
                ->onApplication($application)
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
                ->onApplication($application)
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
            ->withParent($person = $application->getPrimaryPerson())
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
            ]);

        PublishInsight::dispatch(
            to: $person,
            from: DataSource::Equifax,
            for: InsightType::Address,
            withDataFrom: $equifaxReport,
        );

        expect($application->insights)
            ->toHaveCount(3)
            ->and($person->insights)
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
        $this->availableInsightPublisher(EquifaxCreditScoreInsightsPublisher::class);

        $application = Application::factory()
            ->owned()
            ->consumerIndividual()
            ->create();

        Feature::for($application->owner)->activate(ApplicationInsights::class);

        $equifaxReport = EquifaxReport::factory()
            ->withParent($person = $application->getPrimaryPerson())
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-various-score-types-response'),
            ]);

        PublishInsight::dispatch(
            to: $person,
            from: DataSource::Equifax,
            for: InsightType::CreditScore,
            withDataFrom: $equifaxReport,
        );

        expect($application->insights->every(fn ($insight) => $insight->is_applied))->toBeTrue();
    });

    it('publishes insights for the specific entity', function () {
        $this->availableInsightPublisher(EquifaxAddressInsightsPublisher::class);

        $application = Application::factory()
            ->consumerJoint()
            ->create();

        $primaryApplicant = $application->getPrimaryPerson();
        $secondaryApplicant = $application->secondaryPerson();

        $primaryApplicant->insights()->saveMany([
            Insight::factory()
                ->onApplication($application)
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
                ->onApplication($application)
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
            ->withParent($secondaryApplicant)
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
            ]);

        PublishInsight::dispatch(
            to: $secondaryApplicant,
            from: DataSource::Equifax,
            for: InsightType::Address,
            withDataFrom: $equifaxReport,
        );

        expect($application->insights)
            ->toHaveCount(5)
            ->and($primaryApplicant->insights)
            ->toHaveCount(2)
            ->sequence(
                $this->assertAddressInsight(new AddressInsight(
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
                )),
                $this->assertAddressInsight(new AddressInsight(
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
                ))
            )
            ->and($secondaryApplicant->insights)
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

    it('can apply insight data', function () {
        $this->availableInsightPublisher(EquifaxCreditScoreInsightsPublisher::class);

        $application = Application::factory()
            ->owned()
            ->consumerJoint()
            ->create();

        Feature::for($application->owner)->activate(ApplicationInsights::class);

        $primaryApplicant = $application->getPrimaryPerson();

        $equifaxReport = EquifaxReport::factory()
            ->withParent($primaryApplicant)
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-various-score-types-response'),
            ]);

        PublishInsight::dispatch(
            to: $primaryApplicant,
            from: DataSource::Equifax,
            for: InsightType::CreditScore,
            withDataFrom: $equifaxReport,
        );

        expect($primaryApplicant->refresh())
            ->comprehensive_credit_score->toBe(610)
            ->one_score->toBe(710)
            ->negative_data_score->toBe(810)
            ->one_to_one_score->toBe(910);
    });
});
