<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\People\Data\Responses;

use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->application = Application::factory()->create();
    $this->application->occupancies()->save(
        Occupancy::factory()->withInvestmentPropertyFinancials()->create()
    );
});

describe('the address dto', function () {
    it('can map from eloquent models', function () {
        expect(OccupancyData::from($this->application->occupancies->first()))
            ->toBeInstanceOf(OccupancyData::class);
    });

    it('can map when address is missing', function () {
        $this->application->occupancies->first()->update([
            'address_id' => null,
        ]);

        expect(OccupancyData::from($this->application->occupancies->first()))
            ->toBeInstanceOf(OccupancyData::class);
    });

    it('can map when asset is missing', function () {
        Asset::query()->delete();

        expect(OccupancyData::from($this->application->occupancies->first()))
            ->toBeInstanceOf(OccupancyData::class);
    });

    it('can map when expense is missing', function () {
        Expense::query()->delete();

        expect(OccupancyData::from($this->application->occupancies->first()))
            ->toBeInstanceOf(OccupancyData::class);
    });

    it('can map when liability is missing', function () {
        Liability::query()->delete();

        expect(OccupancyData::from($this->application->occupancies->first()))
            ->toBeInstanceOf(OccupancyData::class);
    });

    it('can map when there are many assets attached to the address', function () {
        $this->application->occupancies()->saveMany([
            ...Occupancy::factory()->times(3)->create(),
        ]);

        expect(OccupancyData::from($this->application->occupancies->first()))
            ->toBeInstanceOf(OccupancyData::class);
    });

    it('can map when the expense is not attached to the asset', function () {
        $this->application->occupancies()->save(
            $occupancy = Occupancy::factory()->withRentingFinancials()->create()
        );

        expect(OccupancyData::from($occupancy))
            ->toBeInstanceOf(OccupancyData::class)
            ->expenseDetails->not->toBeNull();
    });
});
