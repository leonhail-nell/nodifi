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

        /*
         *if (! empty($package->application()->address)) {
         *    foreach ($package->application()->address as $address) {
         *        dump($address->formatted());
         *    }
         *}
         */
    }

    public function lixiPackageProvider(): iterable
    {
        yield '2521439' => ['lixi-package-mycrm-2521439'];
        //yield '2521440' => ['lixi-package-mycrm-2521440'];
        //yield '2521447' => ['lixi-package-mycrm-2521447'];
        //yield '2521456' => ['lixi-package-mycrm-2521456'];
        //yield '2521457' => ['lixi-package-mycrm-2521457'];
    }
}
