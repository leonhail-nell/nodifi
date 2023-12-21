<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Quotes;

use App\Data\Quotes\QuoteSettingDetailedData;
use App\Models\Application\QuoteSetting;
use Tests\TenantedTestCase;

/**
 * @group Quotes
 */
class QuoteSettingDetailedDataTest extends TenantedTestCase
{
    /** @test */
    public function it_build_a_quote_setting_dto_from_quote_setting(): void
    {
        $quoteSetting = QuoteSetting::factory()->forJetski()->create([
            'property_owner' => null,
        ]);

        $this->assertInstanceOf(QuoteSettingDetailedData::class, QuoteSettingDetailedData::from($quoteSetting));
    }
}
