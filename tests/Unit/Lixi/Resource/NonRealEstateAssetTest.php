<?php

namespace Tests\Unit\Lixi\Resource;

use App\Nodifi\Lixi\Enum\NonRealEstateAssetType;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;
use Illuminate\Testing\Assert;
use Tests\TestCase;

/**
 * @group Lixi
 * @group Lixi-Resource
 */
class NonRealEstateAssetTest extends TestCase
{
    /** @test */
    public function it_can_identify_asset_ownership(): void
    {
        $asset = new NonRealEstateAsset([
            'PercentOwned' => [
                'Owner' => [
                    [
                        '@Percent' => 75.00,
                        '@x_Party' => 'ABC_123',
                    ],
                    [
                        '@Percent' => 15.00,
                        '@x_Party' => 'DEF_456',
                    ],
                    [
                        '@Percent' => 7.00,
                        '@x_Party' => 'GHI_789',
                    ],
                    [
                        '@Percent' => 3.00,
                        '@x_Party' => 'JKL_012',
                    ],
                ],
            ],
        ]);

        $this->assertSame([
            'ABC_123' => 75.00,
            'DEF_456' => 15.00,
            'GHI_789' => 7.00,
            'JKL_012' => 3.00,
        ], $asset->ownership($asset->percentOwned->owner)->toArray());
    }

    /** @test */
    public function it_ignores_non_controlling_owners(): void
    {
        $asset = new NonRealEstateAsset([
            'PercentOwned' => [
                'Owner' => [
                    [
                        '@Percent' => 75.00,
                        '@x_Party' => 'ABC_123',
                    ],
                    [
                        '@Percent' => 25.00,
                        '@x_Party' => 'DEF_456',
                    ],
                    [
                        '@Percent' => 0.00,
                        '@x_Party' => 'GHI_789',
                    ],
                ],
            ],
        ]);

        $this->assertSame([
            'ABC_123' => 75.00,
            'DEF_456' => 25.00,
        ], $asset->ownership($asset->percentOwned->owner)->toArray());
    }

    /** @test */
    public function it_correctly_identifies_the_financial_institution(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Financial Asset',
            'FinancialAsset' => [
                '@Description' => 'This is the description',
                '@Type' => 'Savings Account',
                'AccountNumber' => [
                    '@FinancialInstitution' => 'Westpac Bank',
                    '@OtherFIName' => '',
                ],
            ],
        ]);

        Assert::assertArraySubset([
            'financial_institution' => 'Westpac Bank',
            'other_institution' => null,
        ], $asset->toNodifi());
    }

    /** @test */
    public function it_correctly_identifies_the_other_financial_institution(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Financial Asset',
            'FinancialAsset' => [
                '@Description' => 'This is the description',
                '@Type' => 'Savings Account',
                'AccountNumber' => [
                    '@FinancialInstitution' => 'Other',
                    '@OtherFIName' => 'Adelaide Bank',
                ],
            ],
        ]);

        Assert::assertArraySubset([
            'financial_institution' => 'Other',
            'other_institution' => 'Adelaide Bank',
        ], $asset->toNodifi());
    }

    /** @test */
    public function it_correctly_identifies_bank_account_details(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Financial Asset',
            'FinancialAsset' => [
                '@Description' => 'Commonwealth Bank of Australia',
                '@Type' => 'Savings Account',
                'AccountNumber' => [
                    '@AccountName' => 'Savings',
                    '@AccountNumber' => '987654321',
                    '@BSB' => '123456',
                    '@FinancialInstitution' => 'Other',
                    '@OtherFIName' => 'Commonwealth Bank of Australia',
                ],
            ],
        ]);

        Assert::assertArraySubset([
            'financial_institution' => 'Other',
            'other_institution' => 'Commonwealth Bank of Australia',
            'bank_account_name' => 'Savings',
            'bank_account_number' => '987654321',
            'bsb_number' => '123456',
        ], $asset->toNodifi());
    }

    /** @test */
    public function it_correctly_identifies_motor_vehicle_details(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Motor Vehicle and Transport',
            'MotorVehicle' => [
                '@Type' => 'Car',
                '@Make' => 'Tesla',
                '@Model' => 'Model 3',
                '@Year' => '2022',
                '@Variant' => 'Long Range',
            ],
        ]);

        Assert::assertArraySubset([
            'kind_id' => '10-33',
            'make' => 'Tesla',
            'model' => 'Model 3 Long Range',
            'year_of_manufacture' => '2022',
        ], $asset->toNodifi());
    }

    /** @test */
    public function it_correctly_identifies_tools_of_trade_details(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Tools of Trade',
            'ToolsOfTrade' => [
                '@Type' => 'Camera',
                '@Make' => 'Sony',
                '@Model' => 'A6400',
            ],
        ]);

        Assert::assertArraySubset([
            'kind_id' => '10-31',
            'make' => 'Sony',
            'model' => 'A6400',
        ], $asset->toNodifi());
    }

    /** @test */
    public function it_correctly_identifies_other_asset_details(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Other',
            'OtherAsset' => [
                '@Type' => 'Home Contents',
                '@Description' => 'Everything I own',
            ],
        ]);

        Assert::assertArraySubset([
            'kind_id' => '10-6',
            'asset_description' => 'Everything I own',
            'description_other' => 'Everything I own',
        ], $asset->toNodifi());
    }

    /**
     * @test
     *
     * @dataProvider assetTypeProvider
     */
    public function it_can_identify_the_correct_asset_element(string $type): void
    {
        $type = NonRealEstateAssetType::from($type);

        $asset = new NonRealEstateAsset([
            'type' => $type->value,
            $type->element() => [],
        ]);

        $this->assertInstanceOf(AssetDescriptor::class, $asset->asset());
    }

    /** @test */
    public function it_handles_asset_type_not_set(): void
    {
        $asset = new NonRealEstateAsset();

        $this->assertNull($asset->asset());
    }

    /** @test */
    public function it_handles_asset_value(): void
    {
        $asset = new NonRealEstateAsset([
            'EstimatedValue' => [
                '@Value' => 100.00,
            ],
        ]);

        $this->assertSame(100.00, $asset->estimatedValue());
    }

    /** @test */
    public function it_handles_asset_value_not_set(): void
    {
        $asset = new NonRealEstateAsset();

        $this->assertNull($asset->estimatedValue());

        $asset = new NonRealEstateAsset([
            'EsimatedValue' => [
                '@Value' => '',
            ],
        ]);

        $this->assertNull($asset->estimatedValue());
    }

    /** @test */
    public function it_correctly_identifies_a_bike_asset(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Motor Vehicle and Transport',
            'MotorVehicle' => [
                '@Description' => '2022 Harley (Bike)',
                '@Type' => 'Car',
            ],
        ]);

        $this->assertTrue($asset->isMotorcycle());

        Assert::assertArraySubset([
            'kind_id' => '10-44',
        ], $asset->toNodifi());
    }

    /** @test */
    public function it_correctly_resolves_the_kind_for_motorcycle(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Motor Vehicle and Transport',
            'MotorVehicle' => [
                '@Type' => 'Motorcycle',
            ],
        ]);

        $this->assertSame('10-44', $asset->resolveKind());
    }

    /** @test */
    public function it_correctly_resolves_the_kind_for_lixi_motorcycle(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Motor Vehicle and Transport',
            'MotorVehicle' => [
                '@Type' => 'Car',
                '@Description' => 'Not really a (Bike)',
            ],
        ]);

        $this->assertSame('10-44', $asset->resolveKind());
    }

    /** @test */
    public function it_correctly_resolves_a_car(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Motor Vehicle and Transport',
            'MotorVehicle' => [
                '@Type' => 'Car',
                '@Description' => 'Tesla Model 3 Long Range (2022)',
            ],
        ]);

        $this->assertSame('10-33', $asset->resolveKind());
    }

    /** @test */
    public function it_resolve_kind_when_not_set(): void
    {
        $asset = new NonRealEstateAsset([
            '@Type' => 'Motor Vehicle and Transport',
            'MotorVehicle' => [
            ],
        ]);

        $this->assertNull($asset->resolveKind());
    }

    public static function assetTypeProvider(): iterable
    {
        foreach (NonRealEstateAssetType::toArray() as $label => $value) {
            yield $value => [$label];
        }
    }
}
