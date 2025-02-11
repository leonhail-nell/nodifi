<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems;

use Database\Seeders\HemsLendersSeeder;
use Database\Seeders\HemsTableSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\Group;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\CalculatorTestCase;

#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
abstract class Hems extends CalculatorTestCase
{
    use DatabaseTransactions;

    protected $connectionsToTransact = ['central'];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(HemsLendersSeeder::class);
        $this->seed(HemsTableSeeder::class);
    }
}
