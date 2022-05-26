<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed\BusinessIncome;
use Tests\Unit\Lixi\Resource\MappingTest;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class SelfEmployedIncomeTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_self_employed_income()
    {
        $income = new BusinessIncome($this->fixture('self-employed-income'));

        $this->assertSame([
            'start_date' => '2009-04-04',
            'end_date' => '2016-07-05',
            'net_income' => 100000.00,
        ], $income->toNodifi());
    }
}
