<?php

declare(strict_types=1);

namespace Tests\Unit\Data\Quotes;

use App\Data\Quotes\QuoteSettingDetailedData;
use App\Models\Application\QuoteSetting;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Quotes');

it('build a quote setting dto from quote setting', function () {
    $quoteSetting = QuoteSetting::factory()->forJetski()->create([
        'property_owner' => null,
    ]);

    expect(QuoteSettingDetailedData::from($quoteSetting))->toBeInstanceOf(QuoteSettingDetailedData::class);
});
