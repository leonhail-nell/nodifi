<?php

namespace Tests\Unit\FAM;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Validation;
use App\Nodifi\ValidationEngine\ValidationEngine;
use Tests\Concerns\FactoryHelpers;
use Tests\Concerns\YieldsResources;
use Tests\TenantedTestCase;

class ValidationResourcesRelationshipTest extends TenantedTestCase
{
    use YieldsResources;

    /**
     * @test
     * @dataProvider famResourceProvider
     */
    public function it_validates_resource_relationships(string $resource)
    {
        if (in_array($resource, ['boxes', 'leads', 'parts', 'lender-subs'])) {
            $this->markTestSkipped("{$resource} does not have validations");
        }

        $this->associateToValidation($resource);
    }

    private function associateToValidation($resource)
    {
        $record = FactoryHelpers::factory($resource)->create();

        for ($i = 0; $i < 3; $i++) {
            $this->createValidation($resource, $record);
        }

        $validations = Validation::where('validatable_type', str_replace('-', '_', $resource));

        $this->makeOutput($resource, $record);
        $this->makeOutput($resource, $validations->get(), 1);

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

    private function makeOutput($resource, $record, $is_inverse = false)
    {
        if (! $is_inverse) {
            return [
                $resource => [
                    'id' => $record->id,
                    'validations' => [
                        'ids' => $record->validations->pluck('id')->toArray(),
                        'validatable_id' => array_unique($record->validations->pluck('validatable_id')->toArray())[0],
                        'validatable_type' => array_unique($record->validations->pluck('validatable_type')->toArray())[0],
                    ],
                ],
            ];
        }

        return [
            'validations' => [
                'id' => $record->first()->id,
                'validatable_id' => $record->first()->validatable_id,
                'validatable_type' => $record->first()->validatable_type,
                'validatable' => [
                    $resource => [
                        'id' => $record->first()->validatable->id,
                    ],
                ],
            ],
        ];
    }
}
