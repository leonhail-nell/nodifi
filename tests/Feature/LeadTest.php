<?php

namespace Tests\Feature;

use App\Models\Application\Lead;
use App\Nodifi\Enum\Kinds\Part;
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

    /**
     * @test
     *
     * @dataProvider defaultPartKindProvider
     */
    public function it_defaults_part_kind_for_commercial_applications($type, $kind)
    {
        $lead = Lead::factory()->create();
        $lead->application_type = $type;
        $lead->save();

        $this->assertEquals($lead->person_1_part, $kind());
    }

    public function defaultPartKindProvider()
    {
        yield [
            'type' => 'Commercial - Company',
            'kind' => fn () => Part::director()->value,
        ];

        yield [
            'type' => 'Commercial - Partnership',
            'kind' => fn () => Part::partner()->value,
        ];

        yield [
            'type' => 'Commercial - PAYG Chattel Mortgage',
            'kind' => fn () => Part::applicant()->value,
        ];

        yield [
            'type' => 'Commercial - Sole Trader',
            'kind' => fn () => Part::applicant()->value,
        ];

        yield [
            'type' => 'Commercial - Trust - Individual - Trustee',
            'kind' => fn () => Part::trustee()->value,
        ];

        yield [
            'type' => 'Commercial - Trust - Company - Trustee',
            'kind' => fn () => Part::director()->value,
        ];
    }
}
