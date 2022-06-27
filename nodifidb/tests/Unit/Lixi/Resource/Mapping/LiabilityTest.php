<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;
use Illuminate\Foundation\Testing\Assert;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class LiabilityTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_a_liability()
    {
        $liability = new Liability($this->fixture('liability'));

        Assert::assertArraySubset([
            'kind_id' => '13-24',
            'to_be_paid_out' => 'No',
            'amount_financed' => 1500000.0,
            'financial_institution' => 'Other',
            'other_institution' => 'Adelaide Bank',
        ], $liability->toNodifi());

        $this->assertSame(5000.00, $liability->monthlyRepaymentAmount());
    }
}
