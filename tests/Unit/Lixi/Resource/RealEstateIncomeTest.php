<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;
use Illuminate\Support\Carbon;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class RealEstateIncomeTest extends Mapping
{
    /** @test */
    public function it_identifies_the_monthly_rental_income_amount(): void
    {
        Carbon::setTestNow('2022-06-28');

        $asset = new RealEstateAsset([
            'RentalIncome' => [
                [
                    '@Frequency' => 'Weekly',
                    '@RentalAmount' => 400.00,
                ],
                [
                    '@Frequency' => 'Monthly',
                    '@RentalAmount' => 1500.00,
                ],
            ],
        ]);

        $this->assertSame([
            'person_id' => null,
            'incomeable_type' => 'assets',
            'incomeable_id' => null,
            'kind_id' => '12-21',
            'address_id' => null,
            'employment_job_status' => 'Other Income',
            'income_period' => 'Monthly',
            'income_situation' => 'Secondary',
            'investment_income' => 3233.00,
            'net_monthly_amount' => 3233.00,
            'start_date' => '2021-12-30',
        ], $asset->income());
    }

    /** @test */
    public function it_handles_no_rental_income_set(): void
    {
        Carbon::setTestNow('2022-06-28');

        $this->assertSame([
            'person_id' => null,
            'incomeable_type' => 'assets',
            'incomeable_id' => null,
            'kind_id' => '12-21',
            'address_id' => null,
            'employment_job_status' => 'Other Income',
            'income_period' => 'Monthly',
            'income_situation' => 'Secondary',
            'investment_income' => 0.00,
            'net_monthly_amount' => 0.00,
            'start_date' => '2021-12-30',
        ], (new RealEstateAsset)->income());
    }

    /** @test */
    public function it_handles_rental_income(): void
    {
        Carbon::setTestNow('2022-06-27');

        $this->assertSame([
            'person_id' => 'Family_5163091',
            'incomeable_type' => 'assets',
            'incomeable_id' => 'FinancialInfo_7846714',
            'kind_id' => '12-21',
            'address_id' => 'Address_3421327',
            'employment_job_status' => 'Other Income',
            'income_period' => 'Monthly',
            'income_situation' => 'Secondary',
            'investment_income' => 3466.00,
            'net_monthly_amount' => 3466.00,
            'start_date' => '2021-12-29',
        ], (new RealEstateAsset($this->fixture('investment-income-asset')))->income());
    }
}
