<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems;

use Database\Seeders\HemsLendersSeeder;
use Database\Seeders\HemsTableSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\CalculatorTestCase;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 */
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
