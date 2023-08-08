<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\RateEstimate;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SecuredAssetDetails;
use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\Lookups\Wisr\SaleType;
use App\Nodifi\Enum\Values\Lookups\Wisr\VehicleCondition;
use App\Nodifi\Enum\Values\SaleType as NodifiSaleType;
use Spatie\Enum\Phpunit\EnumAssertions;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class SecuredAssetDetailsTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_secured_asset_details(): void
    {
        $application = $this->traveler->getApplication();

        $securedAsset = SecuredAssetDetails::fromModel($application->purchases->first());

        $this->assertMatchesJsonSnapshot($securedAsset->toArray());
    }

    /** @test */
    public function it_handles_null_secured_asset_details(): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => (string) LoanType::unsecured(),
        ]);

        $this->assertNull(RateEstimate::fromModel($application)->securedAssetDetails);
        $this->assertNull(SubmitApplication::forRateEstimateOffer('testing', $application)->securedAssetDetails);
    }

    /** @test */
    public function it_handles_empty_secured_asset_object_when_unsecured_loan(): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => (string) LoanType::unsecured(),
            'sale_type' => null,
        ]);
        $application->purchases()->first()->update([
            'year_of_manufacture' => null,
            'vendor_known' => null,
            'odometer' => null,
            'vin' => null,
            'registration_number' => null,
            'registration_state' => null,
        ]);

        tap(SecuredAssetDetails::fromModel($application->purchases->first()), function (SecuredAssetDetails $asset) {
            $this->assertSame(0, $asset->approximateAge);

            $this->assertNull($asset->odometerReading);
            $this->assertNull($asset->registrationPlate);
            $this->assertNull($asset->registrationState);
            $this->assertNull($asset->saleType);
            $this->assertNull($asset->vin);
            $this->assertNull($asset->yearOfManufacture);

            $this->assertFalse($asset->isKnown);

            $this->assertNull($asset->toArray()['registrationState']);

            EnumAssertions::assertSameEnum(VehicleCondition::used(), $asset->condition);
        });
    }

    /**
     * @test
     *
     * @dataProvider yearOfManufactureProvider
     */
    public function it_computes_approxiamte_age_correctly(
        int $yearOfManufacture, int $expected
    ): void {
        $application = $this->traveler->getApplication();
        $application->purchases()->first()->update([
            'year_of_manufacture' => $yearOfManufacture,
        ]);

        $securedAsset = SecuredAssetDetails::fromModel($application->purchases->first());

        tap($securedAsset->toArray(), function (array $serialised) use ($yearOfManufacture, $expected) {
            $this->assertEquals($yearOfManufacture, $serialised['yearOfManufacture']);
            $this->assertEquals($expected, $serialised['approximateAge']);
        });
    }

    /** @test */
    public function it_maps_the_sale_type_correctly(): void
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'sale_type' => (string) NodifiSaleType::privateSale(),
        ]);

        $this->assertSame(SaleType::private()->value, SecuredAssetDetails::fromModel($application->purchases->first())->saleType->value);
    }

    public function yearOfManufactureProvider(): array
    {
        return [
            '2012' => [2012, 11],
            '2003' => [2003, 20],
            '2022' => [2022, 1],
            '0' => [0, 22],
        ];
    }
}
