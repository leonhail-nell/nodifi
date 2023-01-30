<?php

namespace Tests\Unit\FAM;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Validation;
use App\Nodifi\ValidationEngine\ValidationEngine;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

/**
 * @group FAM
 */
class ValidationResourcesRelationshipTest extends TenantedTestCase
{
    use YieldsResources;

    /**
     * @test
     *
     * @dataProvider validatableFamResourceProvider
     */
    public function it_validates_resource_relationships(string $resource)
    {
        $record = FactoryHelpers::factory($resource)->create();

        for ($i = 0; $i < 3; $i++) {
            $this->createValidation($resource, $record);
        }

        $validations = Validation::where('validatable_type', str_replace('-', '_', $resource));

        $this->assertNotEmpty($record->validations);
        $this->assertNotNull($validations->first()->validatable);
    }

    private function createValidation($resource, $record)
    {
        $rule = Resources::getRandomRecords('validation-rules', [
            'resource' => $resource,
        ]);

        Validation::forceCreate([
            'rule_resource' => $rule->resource,
            'rule_name' => $rule->name,
            'rule_level' => $rule->level,
            'passed' => 1,
            'status' => ValidationEngine::status200(),
            'message' => 'Validation passed.',
            'validation_rule_id' => $rule->getKey(),
            'validatable_type' => $record->getMorphClass(),
            'validatable_id' => $record->getKey(),
        ]);
    }
}
