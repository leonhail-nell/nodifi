<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment;
use Illuminate\Foundation\Testing\Assert;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class OtherCommitmentTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_an_other_commitment()
    {
        $otherCommitment = new OtherCommitment($this->fixture('other-commitment'));

        Assert::assertArraySubset([
            'kind_id' => '11-16',
            'expense_group' => 'Other Expense',
            'payment_amount' => 50.00,
            'payment_frequency' => 'Monthly',
            'ownership' => [
                'Family_5163095' => 100.00,
            ],
        ], $otherCommitment->toNodifi());
    }
}
