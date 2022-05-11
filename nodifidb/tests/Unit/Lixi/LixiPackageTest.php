<?php

namespace Tests\Unit\Lixi;

use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\Resources\Package;
use App\Nodifi\Lixi\Resources\Package\Attachment;
use App\Nodifi\Lixi\Resources\Package\Content;
use App\Nodifi\Lixi\Resources\Package\Content\Application;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

class LixiPackageTest extends TestCase
{
    use HasPayloads;

    /**
     * @test
     * @dataProvider lixiPackageProvider
     */
    public function it_can_load_a_lixi_package_into_data_transfer_objects(string $package)
    {
        $payload = $this->fixture($package);

        ray($package);

        $package = new LixiPackage($payload);

        ray($package->package->toArray());

        $this->assertInstanceOf(Package::class, $package->package);
        $this->assertInstanceOf(Content::class, $package->package->content);
        $this->assertInstanceOf(Application::class, $package->package->content->application);
        $this->assertInstanceOf(Application::class, $package->application());

        if (! empty($package->attachments())) {
            $this->assertContainsOnlyInstancesOf(Attachment::class, $package->attachments());
        }
    }

    public function lixiPackageProvider(): iterable
    {
        //yield 'Car loan' => ['lixi-package-car-loan'];
        //yield 'Asset finance' => ['lixi-package-asset-finance'];
        //yield 'Company applicant' => ['lixi-package-company-applicant'];
        //yield 'Joint application' => ['lixi-package-joint-application'];
        yield 'Single applicant' => ['lixi-package-single-applicant'];
    }
}
