<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems;

use Database\Seeders\HemsLendersSeeder;
use Database\Seeders\HemsTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Tests\Concerns\AssertsMoney;
use Tests\Feature\Services\ServiceabilityCalculator\Concerns\HasServiceabilityInput;
use Tests\TestCase;

abstract class HemsLookupTest extends TestCase
{
    use AssertsMoney;
    use HasServiceabilityInput;
    use RefreshDatabase;

    protected $connectionsToRefresh = ['central'];

    protected $connectionsToTransact = ['central'];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(HemsLendersSeeder::class);
        $this->seed(HemsTableSeeder::class);
    }

    /**
     * @return class-string<\App\Nodifi\Serviceability\Calculator\Calculator>
     */
    abstract protected function calculator(): string;

    /**
     * @test
     *
     * @dataProvider hemsLookupProvider
     *
     * @param  class-string<\App\Nodifi\Serviceability\Calculator\Calculator>  $calculator
     */
    public function it_runs_through_the_entire_hems_table(
        int $applicants,
        int $dependants,
        string $relationshipStatus,
        string $state,
        float $applicableHems
    ) {
        $this->assertSameAmount(
            $applicableHems,
            App::make($this->calculator(), ['input' => $this->singleApplicantInput(0, [
                'applicants' => $applicants,
                'dependant_count' => $dependants,
                'relationship_status' => $relationshipStatus,
                'state' => $state,
            ])])->applicableHems()
        );
    }
}
