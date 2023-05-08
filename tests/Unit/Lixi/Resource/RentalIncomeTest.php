<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\RentalIncome;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class RentalIncomeTest extends TestCase
{
    /** @test */
    public function it_calculates_monthly_rental_income(): void
    {
        $income = new RentalIncome([
            '@RentalAmount' => 500.00,
            '@Frequency' => 'Weekly',
        ]);

        $this->assertSame(2166.67, $income->toMonthly());
    }
}
