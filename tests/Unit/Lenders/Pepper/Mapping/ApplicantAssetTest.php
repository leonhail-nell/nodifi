<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\ApplicantAsset;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Application;
use App\Models\Application\Asset as NodifiAsset;
use App\Models\Application\Loan;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

#[Group('Lenders')]
#[Group('Lenders-Mapping')]
#[Group('Lenders-Submission')]
#[Group('Lenders-Pepper')]
#[Group('Lenders-Pepper-Mapping')]
final class ApplicantAssetTest extends ApplicationSubmission
{
    #[Test]
    public function it_returns_asset_owner_if_primary_applicant(): void
    {
        $this->application->primaryApplicant()->assets()->delete();

        $newAsset = $this->application->primaryApplicant()->assets()->save(
            NodifiAsset::factory()
                ->personalAccount()
                ->for(Application::factory()->has(Loan::factory()->consumerIndividual()))
                ->create()
        );

        tap(ApplicantAsset::fromAsset($newAsset), function (ApplicantAsset $asset) {
            $this->assertArrayHasKey('owner', $asset->toArray());
            $this->assertSame(Owner::Primary, $asset->owner);
        });
    }

    #[Test]
    public function it_returns_asset_owner_if_spouse_applicant(): void
    {
        $secondaryPerson = $this->application->people->filter->isSpouse()->first();
        $secondaryPerson->assets()->delete();

        $newAsset = $secondaryPerson->assets()->save(
            NodifiAsset::factory()
                ->personalAccount()
                ->for(Application::factory()->has(Loan::factory()->consumerIndividual()))
                ->create()
        );

        tap(ApplicantAsset::fromAsset($newAsset), function (ApplicantAsset $asset) {
            $this->assertArrayHasKey('owner', $asset->toArray());
            $this->assertSame(Owner::CoBorrower, $asset->owner);
        });
    }

    #[Test]
    public function it_returns_asset_owner_as_joint(): void
    {
        $secondaryPerson = $this->application->people->filter->isSpouse()->first();
        $secondaryPerson->assets()->delete();
        $this->application->primaryApplicant()->assets()->delete();

        $sharedAsset = NodifiAsset::factory()
            ->personalAccount()
            ->for(Application::factory()->has(Loan::factory()->consumerIndividual()))
            ->create();

        $secondaryPerson->assets()->save($sharedAsset);
        $this->application->primaryApplicant()->assets()->save($sharedAsset);

        tap(ApplicantAsset::fromAsset($sharedAsset), function (ApplicantAsset $asset) {
            $this->assertArrayHasKey('owner', $asset->toArray());
            $this->assertSame(Owner::Joint, $asset->owner);
        });
    }
}
