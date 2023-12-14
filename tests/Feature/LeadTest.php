<?php

namespace Tests\Feature;

use App\Models\Application\Lead;
use Tests\TenantedTestCase;

class LeadTest extends TenantedTestCase
{
    /** @test */
    public function it_expands_lead_if_should_expand_set_to_true()
    {
        $lead = Lead::factory()->scenario()->create(['expanded' => 0]);

        $this->assertCount(0, $lead->application->people);

        $lead->update(['should_expand' => true]);

        $this->assertEquals(true, $lead->refresh()->should_expand);
        $this->assertEquals(1, $lead->refresh()->expanded);

        $this->assertCount(1, $lead->application->people);
    }

    /** @test */
    public function it_wont_expand_an_already_expanded_lead()
    {
        $lead = Lead::factory()->scenario()->create(['expanded' => 1]);

        $this->assertCount(0, $lead->application->people);

        $lead->update(['should_expand' => true]);

        $this->assertEquals(true, $lead->refresh()->should_expand);
        $this->assertEquals(1, $lead->refresh()->expanded);

        $this->assertCount(0, $lead->application->people);
    }
}
