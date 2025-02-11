<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial\AdditionalApplicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\ApplicantAsset;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Application;
use App\Models\Application\Asset as NodifiAsset;
use Database\Seeders\Tests\PepperCommercialApplicationTestSeeder;
use Database\Seeders\Tests\PepperCommercialSoleTraderApplicationTestSeeder;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

#[Group('Lenders')]
#[Group('Lenders-Mapping')]
#[Group('Lenders-Submission')]
#[Group('Lenders-Pepper')]
#[Group('Lenders-Pepper-Mapping')]
final class ApplicantAssetTest extends TenantedTestCase
{
    use MatchesSnapshots;

    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2022-11-01');

        $this->seed(PepperCommercialApplicationTestSeeder::class);
        $this->seed(PepperCommercialSoleTraderApplicationTestSeeder::class);

        $this->application = Application::firstWhere('guid', PepperCommercialApplicationTestSeeder::APPLICATION_SECURED);
    }

    #[Test]
    public function it_returns_asset_owner_in_applicant_assets_for_additional_applicant(): void
    {
        $this->application->getPrimaryPerson()->assets()->delete();

        $asset = $this->application->getPrimaryPerson()->assets()->save(
            NodifiAsset::factory()
                ->personalAccount()
                ->create()
        );

        $details = ApplicantAsset::fromAsset($asset);

        $this->assertArrayHasKey('owner', $details->toArray());
        $this->assertSame(Owner::Primary, $details->owner);
    }

    #[Test]
    public function it_returns_null_if_primary_business(): void
    {
        $newAsset = $this->application->primaryBusiness()->assets()->save(
            NodifiAsset::factory()
                ->personalAccount()
                ->create()
        );

        tap(ApplicantAsset::fromAsset($newAsset), function (ApplicantAsset $asset) {
            $this->assertArrayNotHasKey('owner', $asset->toArray());
        });
    }
}
