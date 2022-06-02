<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class RealEstateIncomeTest extends MappingTest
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
            'person_id' => null,
            'incomeable_type' => 'assets',
            'incomeable_id' => null,
            'kind_id' => '12-21',
            'address_id' => null,
            'employment_job_status' => 'Other Income',
            'income_period' => 'Monthly',
            'income_situation' => 'Current',
            'investment_income' => 3233.33,
        ], $asset->income());
    }

    /** @test */
    public function it_handles_no_rental_income_set()
    {
        $this->assertSame([
            'person_id' => null,
            'incomeable_type' => 'assets',
            'incomeable_id' => null,
            'kind_id' => '12-21',
            'address_id' => null,
            'employment_job_status' => 'Other Income',
            'income_period' => 'Monthly',
            'income_situation' => 'Current',
            'investment_income' => 0.00,
        ], (new RealEstateAsset)->income());
    }

    /** @test */
    public function it_handles_rental_income()
    {
        $this->assertSame([
            'person_id' => 'Family_5163091',
            'incomeable_type' => 'assets',
            'incomeable_id' => 'FinancialInfo_7846714',
            'kind_id' => '12-21',
            'address_id' => 'Address_3421327',
            'employment_job_status' => 'Other Income',
            'income_period' => 'Monthly',
            'income_situation' => 'Current',
            'investment_income' => 3466.67,
        ], (new RealEstateAsset($this->fixture('investment-income-asset')))->income());
    }
}
