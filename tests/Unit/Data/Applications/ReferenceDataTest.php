<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\ReferenceData;
use App\Models\Application\Reference;
use Tests\TenantedTestCase;

class ReferenceDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_reference_data()
    {
        $reference = Reference::factory()->withApplication()->create([
            'address_id' => null,
            'relationship' => null,
            'business_name' => null,
        ]);

        $referenceData = ReferenceData::from($reference);

        $this->assertInstanceOf(ReferenceData::class, $referenceData);
    }
}
