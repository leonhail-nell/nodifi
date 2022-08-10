<?php

namespace Tests\Unit;

use Tests\TenantedTestCase;
use Tests\Concerns\YieldsResources;
use Tests\Concerns\FactoryHelpers;
use App\Http\Helpers\JsonApi\Resources;

class SubmissionResourcesTest extends TenantedTestCase
{
    use YieldsResources;
    /**
     * @test
     * @dataProvider famSubmissionResourceProvider
     */
    public function it_can_update_a_single_property_in_external_data(?string $submissionResource) {
        
        $submission = FactoryHelpers::factory($submissionResource)->create([
            'external_data' => [
                'test' => '123',
                'hello' => 'world',
            ],
        ]);

        $submission->update([
            'external_data' => [
                'test' => '456',
            ],
        ]);

        $this->assertSame([
            'test' => '456',
            'hello' => 'world',
        ], $submission->external_data);
    }

    /**
     * @test
     * @dataProvider famSubmissionResourceProvider
     */
    public function it_can_update_a_single_property_in_nested_object_in_external_data(?string $submissionResource) {
        
        $submission = FactoryHelpers::factory($submissionResource)->create([
            'external_data' => [
                'apple' => [
                    'taste' => 'sour',
                    'colour' => 'red',
                ],
                'banana' => 'yellow',
            ],
        ]);

        $submission->update([
            'external_data' => [
                'apple' => [
                    'colour' => 'pink',
                ],
            ],
        ]);

        $this->assertSame([
            'apple' => [
                'taste' => 'sour',
                'colour' => 'pink',
            ],
            'banana' => 'yellow',
        ], $submission->external_data);
    }

    /**
     * @test
     * @dataProvider famSubmissionResourceProvider
     */
    public function it_can_return_a_json_object_from_external_data(?string $submissionResource)
    {
        $submission = FactoryHelpers::factory($submissionResource)->create([
            'external_data' => [
                'test' => '123',
                'hello' => 'world',
            ],
        ]);

        $this->assertJson($submission->getOriginal('external_data'));
    }
    
    /**
     * @test
     * @dataProvider famSubmissionResourceProvider
     */
    public function it_can_empty_an_external_data(?string $submissionResource)
    {
        $submission = FactoryHelpers::factory($submissionResource)->create([
            'external_data' => [
                'test' => '123',
                'hello' => 'world',
            ],
        ]);
        
        $submission->update([
            'external_data' => null,
        ]);
        
        $this->assertNull($submission->external_data);
    }
    
    /**
     * @test
     * @dataProvider famSubmissionResourceProvider
     */
    public function it_can_set_a_single_property_null_in_external_data(?string $submissionResource)
    {
        $submission = FactoryHelpers::factory($submissionResource)->create([
            'external_data' => [
                'apple' => [
                    'taste' => 'sour',
                    'colour' => 'red',
                ],
                'banana' => 'yellow',
            ],
        ]);
        
        $submission->update([
            'external_data' => [
                'apple' => [
                    'taste' => null,
                ],
            ],
        ]);
        
        $this->assertSame([
            'apple' => [
                'taste' => null,
                'colour' => 'red',
            ],
            'banana' => 'yellow',
        ], $submission->external_data);
    }
}
