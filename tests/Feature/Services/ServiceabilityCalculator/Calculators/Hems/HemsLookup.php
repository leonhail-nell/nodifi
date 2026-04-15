<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems;

use App\Nodifi\Serviceability\Calculator\Calculator;
use Illuminate\Support\Facades\App;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\AssertsMoney;
use Tests\Feature\Services\ServiceabilityCalculator\Concerns\HasServiceabilityInput;
use Tests\KnowledgeTestCase;

abstract class HemsLookup extends KnowledgeTestCase
{
    use AssertsMoney;
    use HasServiceabilityInput;

    /**
     * @return class-string<Calculator>
     */
    abstract protected function calculator(): string;

    #[DataProvider('hemsLookupProvider')]
    #[Test]
    public function it_runs_through_the_entire_hems_table(
        int $applicants,
        int $dependants,
        string $relationshipStatus,
        string $state,
        float $applicableHems,
    ): void {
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
