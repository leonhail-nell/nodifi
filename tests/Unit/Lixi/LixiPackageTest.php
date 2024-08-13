<?php

namespace Tests\Unit\Lixi;

use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\Resources\Package;
use App\Nodifi\Lixi\Resources\Package\Attachment;
use App\Nodifi\Lixi\Resources\Package\Content;
use App\Nodifi\Lixi\Resources\Package\Content\Application;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\Dependant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Encumbrance;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\Aggregator;
use App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel\LoanWriter;
use App\Nodifi\Lixi\Resources\Types\Address;
use Illuminate\Testing\Assert;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

/**
 * @group Lixi
 */
class LixiPackageTest extends TestCase
{
    use HasPayloads;

    public static function lixiPackageProvider(): iterable
    {
        yield '2521439' => ['lixi/package/mycrm-2521439'];

        yield '2521440' => ['lixi/package/mycrm-2521440'];

        yield '2521447' => ['lixi/package/mycrm-2521447'];

        yield '2521456' => ['lixi/package/mycrm-2521456'];

        yield '2521457' => ['lixi/package/mycrm-2521457'];

        yield 'null related person' => ['lixi/package/mycrm-undefined-offset'];
    }

    /**
     * @test
     *
     * @dataProvider lixiPackageProvider
     */
    public function it_can_load_a_lixi_package_into_data_transfer_objects(string $package): void
    {
        $payload = $this->fixture($package);

        $package = new LixiPackage($payload);

        $this->assertInstanceOf(Package::class, $package->package);
        $this->assertInstanceOf(Content::class, $package->package->content);
        $this->assertInstanceOf(Application::class, $package->package->content->application);
        $this->assertInstanceOf(Application::class, $package->application());

        if (! empty($package->attachments())) {
            $this->assertContainsOnlyInstancesOf(Attachment::class, $package->attachments());
        }
    }

    /** @test */
    public function it_identifies_all_reference_types(): void
    {
        $payload = $this->fixture('lixi/package/mycrm-2521439');

        $package = new LixiPackage($payload);

        Assert::assertArraySubset([
            'LoanScenario-2521439-' => ['path' => 'application'],
            'Address_6460333' => ['path' => 'application.address.0'],
            'Address_3421327' => ['path' => 'application.address.1'],
            'Address_6460334' => ['path' => 'application.address.2'],
            'Address_3726633' => ['path' => 'application.address.3'],
            'Address_3247730' => ['path' => 'application.address.4'],
            'Family_238131' => ['path' => 'application.companyApplicant.0'],
            'Family_4337453' => ['path' => 'application.companyFinancials.0'],
            'Family_4337454' => ['path' => 'application.household.0'],
            'Person_5163093' => ['path' => 'application.household.0.dependant.0'],
            'Person_5163094' => ['path' => 'application.household.0.dependant.1'],
            'Family_4337455' => ['path' => 'application.household.1'],
            'FinancialLiability_29453128' => ['path' => 'application.liability.0'],
            'FinancialLiability_29453137' => ['path' => 'application.liability.1'],
            'FinancialLiability_29453131' => ['path' => 'application.liability.2'],
            'FinancialLiability_29453135' => ['path' => 'application.liability.3'],
            'FinancialLiability_29453133' => ['path' => 'application.liability.4'],
            'FinancialLiability_29453130' => ['path' => 'application.liability.5'],
            'FinancialLiability_29453113' => ['path' => 'application.liability.6'],
            'FinancialLiability_29453117' => ['path' => 'application.liability.7'],
            'FinancialInfo_7846715' => ['path' => 'application.nonRealEstateAsset.0'],
            'FinancialInfo_7846718' => ['path' => 'application.nonRealEstateAsset.1'],
            'FinancialInfo_7846719' => ['path' => 'application.nonRealEstateAsset.2'],
            'FinancialInfo_7846720' => ['path' => 'application.nonRealEstateAsset.3'],
            'FinancialInfo_7846721' => ['path' => 'application.nonRealEstateAsset.4'],
            'FinancialInfo_7846716' => ['path' => 'application.nonRealEstateAsset.5'],
            'FinancialInfo_7846722' => ['path' => 'application.nonRealEstateAsset.6'],
            'FinancialInfo_7846723' => ['path' => 'application.nonRealEstateAsset.7'],
            'FinancialInfo_7846717' => ['path' => 'application.nonRealEstateAsset.8'],
            'Family_5163091' => ['path' => 'application.personApplicant.0'],
            'Family_5163092' => ['path' => 'application.personApplicant.1'],
            'FinancialInfo_7846713' => ['path' => 'application.realEstateAsset.0'],
            'FinancialLiability_4885558' => ['path' => 'application.realEstateAsset.0.encumbrance.0'],
            'FinancialInfo_7846714' => ['path' => 'application.realEstateAsset.1'],
            'FinancialLiability_4885559' => ['path' => 'application.realEstateAsset.1.encumbrance.0'],
            'Aggregator_2' => ['path' => 'application.salesChannel.aggregator'],
            'Family_4337445' => ['path' => 'application.salesChannel.loanWriter'],
        ], $package->references());
    }

    /** @test */
    public function it_can_fetch_a_resource_by_unique_reference(): void
    {
        tap(new LixiPackage($this->fixture('lixi/package/mycrm-2521439')), function (LixiPackage $package) {
            $this->assertInstanceOf(Address::class, $package->resource('Address_3421327'));
            $this->assertInstanceOf(CompanyApplicant::class, $package->resource('Family_238131'));
            $this->assertInstanceOf(CompanyFinancials::class, $package->resource('Family_4337453'));
            $this->assertInstanceOf(Household::class, $package->resource('Family_4337454'));
            $this->assertInstanceOf(Dependant::class, $package->resource('Person_5163093'));
            $this->assertInstanceOf(Liability::class, $package->resource('FinancialLiability_29453130'));
            $this->assertInstanceOf(NonRealEstateAsset::class, $package->resource('FinancialInfo_7846720'));
            $this->assertInstanceOf(PersonApplicant::class, $package->resource('Family_5163091'));
            $this->assertInstanceOf(RealEstateAsset::class, $package->resource('FinancialInfo_7846713'));
            $this->assertInstanceOf(Encumbrance::class, $package->resource('FinancialLiability_4885558'));
            $this->assertInstanceOf(Aggregator::class, $package->resource('Aggregator_2'));
            $this->assertInstanceOf(LoanWriter::class, $package->resource('Family_4337445'));
        });
    }

    /** @test */
    public function it_handles_a_null_resource_reference(): void
    {
        tap(new LixiPackage($this->fixture('lixi/package/mycrm-2521439')), function (LixiPackage $package) {
            $this->assertNull($package->resource(null));
            $this->assertNull($package->resource('does not exist'));
        });
    }

    /** @test */
    public function it_determines_if_a_package_key_exists(): void
    {
        $package = LixiPackage::make([
            'Package' => [
                'Content' => [
                    'Application' => [
                        'null' => null,
                        'empty' => [],
                        '@UniqueID' => 'abc123',
                        'PersonApplicant' => [
                            [
                                '@ApplicantType' => 'Borrower',
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        $this->assertFalse($package->has('content.application.missing'));
        $this->assertFalse($package->has('content.application.null'));
        $this->assertFalse($package->has('content.application.empty'));

        $this->assertTrue($package->has('content.application.uniqueID'));
        $this->assertTrue($package->has('content.application.personApplicant'));
    }
}
