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
}
