<?php

declare(strict_types=1);

use App\Insights\Data\AddressInsight;
use App\Insights\Enums\CurrentPrevious;
use App\Insights\Processors\EquifaxAddressInsightsProcessor;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Enum\Values\State;
use Tests\Concerns\AssertsInsightProcessors;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(TestCase::class, AssertsInsightProcessors::class, HasPayloads::class);

describe(class_basename(EquifaxAddressInsightsProcessor::class), function () {
    it('does not create any insights if there is no equifax response', function () {
        $equifaxReport = EquifaxReport::factory()
            ->create([
                'response' => null,
            ]);

        $result = new EquifaxAddressInsightsProcessor()->process($equifaxReport);

        expect($result)->toBeCollection()->toBeEmpty();
    });

    it('can create address insights from an equifax response', function () {
        $equifaxReport = EquifaxReport::factory()
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
            ]);

        $result = new EquifaxAddressInsightsProcessor()->process($equifaxReport);

        expect($result)
            ->toBeCollection()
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

    it('maps overseas addresses', function () {
        $equifaxReport = EquifaxReport::factory()
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-overseas-address-response'),
            ]);

        $result = new EquifaxAddressInsightsProcessor()->process($equifaxReport);

        expect($result)
            ->toBeCollection()
            ->sequence(
                fn ($insight) => $insight->toBeInstanceOf(AddressInsight::class)->state->toBe(State::outsideAustralia()),
                fn ($insight) => $insight->toBeInstanceOf(AddressInsight::class)->state->toBe(State::outsideAustralia()),
                fn ($insight) => $insight->toBeInstanceOf(AddressInsight::class)->state->toBe(State::outsideAustralia()),
            );
    });
});
