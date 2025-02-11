<?php

declare(strict_types=1);

use App\Models\Application\Address;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\State;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies the current occupancy', function (): void {
    /** @var \App\Models\Application\Occupancy $current */
    $current = Occupancy::factory()->current()->create();

    /** @var \App\Models\Application\Occupancy $other */
    $previous = Occupancy::factory()->previous()->create();

    $occupancies = Occupancy::current()->get();

    $this->assertTrue($occupancies->contains('id', $current->id));
    $this->assertTrue($current->isCurrent());

    $this->assertFalse($occupancies->contains('id', $previous->id));
    $this->assertFalse($previous->isCurrent());
});

it('identifies the previous occupancy', function (): void {
    /** @var \App\Models\Application\Occupancy $current */
    $current = Occupancy::factory()->current()->create();

    /** @var \App\Models\Application\Occupancy $other */
    $previous = Occupancy::factory()->previous()->create();

    $occupancies = Occupancy::previous()->get();

    $this->assertFalse($occupancies->contains('id', $current->id));
    $this->assertFalse($current->isPrevious());

    $this->assertTrue($occupancies->contains('id', $previous->id));
    $this->assertTrue($previous->isPrevious());
});

it('correctly identifies rental property', function (): void {
    tap(Occupancy::factory()->rentingAgent()->create(), function (Occupancy $occupancy) {
        $this->assertTrue($occupancy->isRental());
    });

    tap(Occupancy::factory()->rentingPrivate()->create(), function (Occupancy $occupancy) {
        $this->assertTrue($occupancy->isRental());
    });

    $this->assertTrue(Occupancy::factory()->rentingAgent()->make()->isRental());

    tap(Occupancy::factory()->ownerOccupied()->create(), function (Occupancy $occupancy) {
        $this->assertFalse($occupancy->isRental());
    });

    tap(Occupancy::factory()->create([
        'residential_category' => 'Owner Occupied',
        'residential_situation' => 'Renter - Agent',
    ]), function (Occupancy $occupancy) {
        $this->assertTrue($occupancy->isRental());
    });

    tap(Occupancy::factory()->create([
        'residential_category' => null,
        'residential_situation' => 'Renter - Agent',
    ]), function (Occupancy $occupancy) {
        $this->assertTrue($occupancy->isRental());
    });
});

it('identifies the address is outside australia', function () {
    /** @var \App\Models\Application\Occupancy $current */
    $occupancy = Occupancy::factory()->current()->create();

    Address::factory()->create([
        'state' => (string) State::outsideAustralia(),
    ])->occupancies()->save($occupancy);

    $this->assertTrue($occupancy->isOutsideAustalia());
});

it('rounds up duration in months', function () {
    $this->travelTo('2023-09-30');

    $income = Occupancy::factory()->current()->make([
        'start_date' => '2021-01-01',
        'end_date' => null,
    ]);

    $this->assertEquals(33, $income->duration_in_months);
});

it('returns the Occupancy duration', function (Occupancy $occupancy, string $days) {
    Date::setTestNow('2021-01-01');

    expect($occupancy->duration->forHumans())->toBe($days);
})->with([
    'Start and end date' => fn () => [
        Occupancy::factory()->current()->create([
            'start_date' => '2020-01-01',
            'end_date' => '2024-02-10',
        ]),
        '4 years 1 month 1 week 2 days',
    ],
    'Current with start date' => fn () => [
        Occupancy::factory()->current()->create([
            'start_date' => '2020-01-01',
            'end_date' => null,
        ]),
        '1 year',
    ],
    'Missing data' => fn () => [
        Occupancy::factory()->current()->create([
            'start_date' => null,
            'end_date' => null,
        ]),
        '0 seconds',
    ],
]);
