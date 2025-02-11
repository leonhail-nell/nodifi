<?php

namespace Tests\Unit\Lenders\Pepper\Mapping\Commercial\AdditionalApplicant;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Commercial\AdditionalApplicants\Liability;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Application;
use App\Models\Application\Liability as NodifiLiability;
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
final class LiabilityTest extends TenantedTestCase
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
    public function it_returns_liability_owner_in_liabilities_for_additional_applicant(): void
    {
        $this->application->getPrimaryPerson()->liabilities()->delete();

        $newLiability = $this->application->getPrimaryPerson()->liabilities()->save(
            NodifiLiability::factory()
                ->mortgageOwner()
                ->create()
        );

        $details = Liability::fromLiability($newLiability);

        $this->assertArrayHasKey('owner', $details->toArray());
        $this->assertSame(Owner::Primary, $details->owner);
    }

    #[Test]
    public function it_returns_null_if_primary_business(): void
    {
        $newLiability = $this->application->primaryBusiness()->liabilities()->save(
            NodifiLiability::factory()
                ->mortgageOwner()
                ->create()
        );

        tap(Liability::fromLiability($newLiability), function (Liability $liability) {
            $this->assertArrayNotHasKey('owner', $liability->toArray());
        });
    }
}
