<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\NotEmployed;
use Illuminate\Foundation\Testing\Assert;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class NotEmployedTest extends TestCase
{
    /** @test */
    public function it_correctly_maps_not_employed()
    {
        $employment = new NotEmployed([
            '@EndDate' => '',
            '@HomeDuties' => 'No',
            '@IncomeStatusOnOrBeforeSettlement' => 'Ongoing',
            '@OnBenefits' => 'No',
            '@Retired' => 'Yes',
            '@SequenceNumber' => 1,
            '@StartDate' => '2000-01-01',
            '@Status' => 'Primary',
            '@Student' => 'No',
            '@UniqueID' => '1',
            'Income' => [
                '@NetGovernmentBenefitsAmount' => 650.00,
                '@NetGovernmentBenefitsFrequency' => 'Fortnightly',
            ],
        ]);

        Assert::assertArraySubset([
            'kind_id' => '12-2',
            'end_date' => null,
            'start_date' => '2000-01-01',
            'income_situation' => 'Current',
            'net_monthly_amount' => 1408.33,
            'income_period' => 'Monthly',
        ], $employment->toNodifi());
    }
}
