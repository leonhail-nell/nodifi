<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;
use Tests\TestCase;

class RealEstateIncomeTest extends TestCase
{
    /** @test */
    public function it_identifies_the_monthly_rental_income_amount()
    {
        $asset = new RealEstateAsset([
            'RentalIncome' => [
                [
                    '@NetRentalAmountFrequency' => 'Weekly',
                    '@NetRentalAmount' => 400.00,
                ],
                [
                    '@NetRentalAmountFrequency' => 'Monthly',
                    '@NetRentalAmount' => 1500.00,
                ],
            ],
        ]);

        $this->assertSame([
            'incomeable_type' => 'assets',
            'incomeable_id' => null,
            'kind_id' => '12-21',
            'address_id' => null,
            'employment_job_status' => 'Other Income',
            'income_period' => 'Monthly',
            'income_situation' => 'Current',
            'net_monthly_amount' => 3233.33,
        ], $asset->income());
    }

    /** @test */
    public function it_handles_no_rental_income_set()
    {
        $this->assertSame([
            'incomeable_type' => 'assets',
            'incomeable_id' => null,
            'kind_id' => '12-21',
            'address_id' => null,
            'employment_job_status' => 'Other Income',
            'income_period' => 'Monthly',
            'income_situation' => 'Current',
            'net_monthly_amount' => 0.00,
        ], (new RealEstateAsset)->income());
    }
}
