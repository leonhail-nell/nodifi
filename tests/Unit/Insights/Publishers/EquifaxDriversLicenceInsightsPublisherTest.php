<?php

declare(strict_types=1);

use App\Insights\Data\DriversLicenceInsight;
use App\Insights\Publishers\EquifaxDriversLicenceInsightsPublisher;
use App\Models\Application\EquifaxReport;
use App\Nodifi\Enum\Values\State;
use Tests\Concerns\AssertsInsightPublishers;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

uses(TestCase::class, HasPayloads::class, AssertsInsightPublishers::class);

it('throws if there is no equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => null,
        ]);

    expect(fn () => new EquifaxDriversLicenceInsightsPublisher()->extract($equifaxReport))
        ->toThrow(RuntimeException::class);
});

it('can create drivers licence insights from an equifax response', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-sample-full-response-v2.0.6'),
        ]);

    $result = new EquifaxDriversLicenceInsightsPublisher()->extract($equifaxReport);

    expect($result)
        ->sequence(
            $this->assertDriversLicenceInsight(new DriversLicenceInsight(
                number: 'A20402707',
                state: null,
                cardNumber: null,
                dateOfExpiry: null,
                firstReportedAt: null,
                lastReportedAt: Date::createFromDate(2014, 9, 25),
            ))
        );
});

it('can full map drivers licence information to an insight', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-full-drivers-licence-response'),
        ]);

    $result = new EquifaxDriversLicenceInsightsPublisher()->extract($equifaxReport);

    expect($result)
        ->sequence(
            $this->assertDriversLicenceInsight(new DriversLicenceInsight(
                number: 'A20402707',
                state: State::outsideAustralia(),
                cardNumber: 'D0123456789',
                dateOfExpiry: Date::createFromDate(2027, 10, 28),
                firstReportedAt: Date::createFromDate(2010, 7, 13),
                lastReportedAt: Date::createFromDate(2014, 9, 25),
            ))
        );
});

it('does not throw when missing drivers licence', function () {
    $equifaxReport = EquifaxReport::factory()
        ->create([
            'response' => $this->xmlFixture('equifax/apply/equifax-apply-missing-drivers-licence-response'),
        ]);

    $result = new EquifaxDriversLicenceInsightsPublisher()->extract($equifaxReport);

    expect($result)->toBeCollection()->toBeEmpty();
});
