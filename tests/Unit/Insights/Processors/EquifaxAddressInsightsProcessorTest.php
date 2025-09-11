<?php

declare(strict_types=1);

use App\Insights\Data\AddressInsight;
use App\Insights\Enums\CurrentPrevious;
use App\Insights\Processors\EquifaxAddressInsightsProcessor;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Enum\Values\State;
use Carbon\CarbonInterface;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(TestCase::class, HasPayloads::class);

describe(class_basename(EquifaxAddressInsightsProcessor::class), function () {
    it('can create address insights from an equifax response', function () {
        $equifaxReport = EquifaxReport::factory()
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
            ]);

        $result = new EquifaxAddressInsightsProcessor()->process($equifaxReport);

        expect($result)
            ->toBeCollection()
            ->and($result->get(0))
            ->toBeInstanceOf(AddressInsight::class)
            ->unitNumber->toBe('41')
            ->streetNumber->toBe('121')
            ->streetName->toBe('HUNSTMANA')
            ->streetType->toBe('CRES')
            ->suburb->toBe('PYRMONT')
            ->state->toBe(State::newSouthWales())
            ->postcode->toBe('2009')
            ->countryCode->toBe('AUS')
            ->type->toBe(CurrentPrevious::Current)
            ->firstReportedAt->toBeInstanceOf(CarbonInterface::class)
            ->firstReportedAt->format('Y-m-d')->toBe('2014-12-02')
            ->lastReportedAt->toBeInstanceOf(CarbonInterface::class)
            ->lastReportedAt->format('Y-m-d')->toBe('2014-12-02')
            ->and($result->get(1))
            ->toBeInstanceOf(AddressInsight::class)
            ->unitNumber->toBe('L')
            ->streetNumber->toBe('90')
            ->streetName->toBe('ARTHUR')
            ->streetType->toBe('ST')
            ->suburb->toBe('NORTH SYDNEY')
            ->state->toBe(State::newSouthWales())
            ->postcode->toBe('2055')
            ->countryCode->toBe('AUS')
            ->type->toBe(CurrentPrevious::Previous)
            ->firstReportedAt->toBeInstanceOf(CarbonInterface::class)
            ->firstReportedAt->format('Y-m-d')->toBe('2001-06-15')
            ->lastReportedAt->toBeInstanceOf(CarbonInterface::class)
            ->lastReportedAt->format('Y-m-d')->toBe('2014-09-25')
            ->and($result->get(2))
            ->toBeInstanceOf(AddressInsight::class)
            ->unitNumber->toBe('1')
            ->streetNumber->toBe('8')
            ->streetName->toBe('BIRCHGROVE')
            ->streetType->toBe('AVE')
            ->suburb->toBe('CANLEY HEIGHTS')
            ->state->toBe(State::newSouthWales())
            ->postcode->toBe('2166')
            ->countryCode->toBe('AUS')
            ->type->toBe(CurrentPrevious::Previous)
            ->firstReportedAt->toBeInstanceOf(CarbonInterface::class)
            ->firstReportedAt->format('Y-m-d')->toBe('2014-06-11')
            ->lastReportedAt->toBeInstanceOf(CarbonInterface::class)
            ->lastReportedAt->format('Y-m-d')->toBe('2014-08-29');
    });

    it('maps overseas addresses', function () {
        $equifaxReport = EquifaxReport::factory()
            ->create([
                'response' => $this->xmlFixture('equifax/apply/equifax-apply-overseas-address-response'),
            ]);

        $result = new EquifaxAddressInsightsProcessor()->process($equifaxReport);

        expect($result)
            ->toBeCollection()
            ->and($result->get(0))
            ->toBeInstanceOf(AddressInsight::class)
            ->state->toBe(State::outsideAustralia())
            ->and($result->get(1))
            ->toBeInstanceOf(AddressInsight::class)
            ->state->toBe(State::outsideAustralia())
            ->and($result->get(2))
            ->toBeInstanceOf(AddressInsight::class)
            ->state->toBe(State::outsideAustralia());
    });
});
