<?php

namespace Tests\Unit;

use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class AssisterSubmissionTest extends TenantedTestCase
{
    /** @test */
    public function it_can_update_a_single_property_in_external_data()
    {
        /** @var \App\Models\Application\AssisterSubmission $assisterSubmission */
        $assisterSubmission = FactoryHelpers::factory('assister-submissions')->create([
            'external_data' => [
                'test' => '123',
                'hello' => 'world',
            ],
        ]);

        $assisterSubmission->update([
            'external_data' => [
                'test' => '456',
            ],
        ]);

        $this->assertSame('456', $assisterSubmission->fresh()->external_data['test']);
        $this->assertSame('world', $assisterSubmission->fresh()->external_data['hello']);
    }

    /** @test */
    public function it_can_update_a_single_property_in_nested_object_in_external_data()
    {
        /** @var \App\Models\Application\AssisterSubmission $assisterSubmission */
        $assisterSubmission = FactoryHelpers::factory('assister-submissions')->create([
            'external_data' => [
                'apple' => [
                    'taste' => 'sour',
                    'colour' => 'red',
                ],
                'banana' => 'yellow',
            ],
        ]);

        $assisterSubmission->update([
            'external_data' => [
                'apple' => [
                    'colour' => 'pink',
                ]
            ],
        ]);

        $this->assertSame('pink', $assisterSubmission->fresh()->external_data['apple']['colour']);
        $this->assertSame('sour', $assisterSubmission->fresh()->external_data['apple']['taste']);
        $this->assertSame('yellow', $assisterSubmission->fresh()->external_data['banana']);
    }

    /** @test */
    public function it_can_return_a_json_object_from_external_data()
    {
        /** @var \App\Models\Application\AssisterSubmission $assisterSubmission */
        $assisterSubmission = FactoryHelpers::factory('assister-submissions')->create([
            'external_data' => [
                'apple' => [
                    'colour' => 'red',
                ],
                'banana' => 'yellow',
            ],
        ]);
        
        $this->assertJson($assisterSubmission->getOriginal()['external_data'], $strict = false);
    }
}
