<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RentalIncome;
use Illuminate\Support\Carbon;
use Illuminate\Testing\Assert;
use Tests\Unit\Lixi\Resource\Mapping;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class RentalIncomeTest extends Mapping
{
    /** @test */
    public function it_correctly_maps_rental_income(): void
    {
        $income = new RentalIncome($this->fixture('rental-income'));

        Assert::assertArraySubset([
            'end_date' => null,
            'income_period' => 'Monthly',
            'income_situation' => 'Secondary',
            'investment_income' => 1300.00,
            'start_date' => '2021-11-22',
        ], $income->toNodifi());
    }

    /** @test */
    public function it_maps_start_date_if_not_set(): void
    {
        Carbon::setTestNow('2022-06-28');

        $income = new RentalIncome([
            '@StartDate' => null,
        ]);

        Assert::assertArraySubset([
            'start_date' => '2021-12-30',
        ], $income->toNodifi());
    }
}
