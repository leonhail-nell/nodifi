<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset;
use Illuminate\Support\Arr;
use Tests\Unit\Lixi\Resource\Mapping;

/**
 * @group Lixi
 * @group Lixi-Mapping
 */
class FinancialAssetTest extends Mapping
{
    /** @test */
    public function it_correctly_maps_a_financial_asset(): void
    {
        $asset = new FinancialAsset($this->fixture('financial-asset'));

        $this->assertSame([
            'financial_institution' => 'Other',
            'other_institution' => 'Commonwealth Bank of Australia',
            'bank_account_name' => 'Savings',
            'bank_account_number' => '987654321',
            'bsb_number' => '123456',
        ], $asset->toNodifi());
    }

    /** @test */
    public function it_correctly_maps_a_financial_asset_with_known_institution(): void
    {
        $fixture = with($this->fixture('financial-asset'), function ($fixture) {
            Arr::set($fixture, 'AccountNumber.@FinancialInstitution', 'Westpac Bank');
            Arr::set($fixture, 'AccountNumber.@OtherFIName', '');

            return $fixture;
        });

        $asset = new FinancialAsset($fixture);

        $this->assertSame([
            'financial_institution' => 'Westpac Bank',
            'other_institution' => null,
            'bank_account_name' => 'Savings',
            'bank_account_number' => '987654321',
            'bsb_number' => '123456',
        ], $asset->toNodifi());
    }
}
