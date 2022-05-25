<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;
use Illuminate\Foundation\Testing\Assert;
use Illuminate\Support\Facades\Date;
use Tests\Unit\Lixi\Resource\MappingTest;

class SelfEmployedTest extends MappingTest
{
    /** @test */
    public function it_correctly_maps_self_employment()
    {
        Date::setTestNow('2022-05-25');

        $employment = new SelfEmployed($this->fixture('employment-self-employed'));

        Assert::assertArraySubset([
            'start_date' => '2009-04-04',
            'end_date' => '2016-07-05',
            'net_income' => 0.00,
            'income' => [
                [
                    'start_date' => '2009-04-04',
                    'end_date' => '2016-07-05',
                    'net_income' => 100000.00,
                ],
            ],
        ], $employment->toNodifi());
    }
}
