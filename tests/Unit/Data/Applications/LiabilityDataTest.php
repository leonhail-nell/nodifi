<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Applications;

use App\Data\Applications\LiabilityData;
use App\Models\Application\Liability;
use Tests\TenantedTestCase;

class LiabilityDataTest extends TenantedTestCase
{
    /** @test */
    public function it_creates_and_returns_the_correct_liability_data()
    {
        $liability = Liability::factory()->withApplication()->create([
            'amount_financed' => null,
            'amount_owing' => null,
            'financial_institution' => null,
            'to_be_paid_out' => null,
        ]);

        $liabilityData = LiabilityData::from($liability);

        $this->assertInstanceOf(LiabilityData::class, $liabilityData);
    }
}
