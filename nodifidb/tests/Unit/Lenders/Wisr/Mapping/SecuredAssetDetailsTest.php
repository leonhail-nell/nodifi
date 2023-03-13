<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SecuredAssetDetails;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class SecuredAssetDetailsTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_secured_asset_details()
    {
        $application = $this->traveler->getApplication();

        $securedAsset = SecuredAssetDetails::fromModel(
            $application->purchases->first()
        );

        $this->assertMatchesJsonSnapshot($securedAsset->toArray());
    }

    /** @test */
    public function it_handles_null_secured_asset_details()
    {
        $application = $this->traveler->getApplication();
        $application->purchases()->first()->update([
            'vendor_known' => null,
            'odometer' => null,
            'vin' => null,
            'registration_number' => null,
        ]);

        $securedAsset = SecuredAssetDetails::fromModel(
            $application->purchases->first()
        );

        tap($securedAsset->toArray(), function (array $serialised) {
            $this->assertNull($serialised['odometerReading']);
            $this->assertNull($serialised['registrationPlate']);
            $this->assertNull($serialised['vin']);
            $this->assertFalse($serialised['isKnown']);
        });
    }

    /**
     * @test
     *
     * @dataProvider yearOfManufactureProvider
     */
    public function it_computes_approxiamte_age_correctly(
        int $yearOfManufacture, int $expected
    ) {
        $application = $this->traveler->getApplication();
        $application->purchases()->first()->update([
            'year_of_manufacture' => $yearOfManufacture,
        ]);

        $securedAsset = SecuredAssetDetails::fromModel(
            $application->purchases->first()
        );

        tap($securedAsset->toArray(), function (array $serialised) use ($yearOfManufacture, $expected) {
            $this->assertEquals($yearOfManufacture, $serialised['yearOfManufacture']);
            $this->assertEquals($expected, $serialised['approximateAge']);
        });
    }

    /** @test */
    public function it_returns_null_when_purchase_is_empty()
    {
        $application = $this->traveler->getApplication();
        $application->purchases()->delete();

        $securedAsset = SecuredAssetDetails::fromModel(
            $application->purchases->first()
        );

        $this->assertNull($securedAsset);
    }

    /** @test */
    public function it_returns_null_when_app_is_unsecured()
    {
        $application = $this->traveler->getApplication();
        $application->loan->update([
            'loan_type' => 'Unsecured',
        ]);

        $securedAsset = SecuredAssetDetails::fromModel(
            $application->purchases->first()
        );

        $this->assertNull($securedAsset);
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
