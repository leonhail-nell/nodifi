<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;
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

        $this->assertSame([
            'to_be_paid_out' => 'No',
            'credit_limit' => null,
            'amount_financed' => null,
            'financial_institution' => 'Adelaide Bank',
            'payment_amount' => 5000.00,
            'payment_frequency' => 'Monthly',
        ], $liability->toNodifi());
    }
}
