<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Liability;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Application;
use App\Models\Application\Liability as NodifiLiability;
use App\Models\Application\Loan;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class LiabilityTest extends ApplicationSubmission
{
    /** @test */
    public function it_correctly_sets_external_identifier(): void
    {
        $libilityModel = NodifiLiability::factory()
            ->for(Application::factory()->has(Loan::factory()->consumerIndividual()))
            ->create();

        tap(Liability::fromLiability($libilityModel), function (Liability $libility) use ($libilityModel) {
            $this->assertNotEmpty($libility->liabilityId);
            $this->assertSame($libilityModel->external_identifier, $libility->liabilityId);
        });
    }

    /** @test */
    public function it_returns_liability_owner_if_primary_applicant(): void
    {
        $this->application->primaryApplicant()->liabilities()->delete();

        $newLiability = $this->application->primaryApplicant()->liabilities()->save(
            NodifiLiability::factory()
                ->mortgageOwner()
                ->for(Application::factory()->has(Loan::factory()->consumerIndividual()))
                ->create()
        );

        tap(Liability::fromLiability($newLiability), function (Liability $liability) {
            $this->assertArrayHasKey('owner', $liability->toArray());
            $this->assertSame(Owner::Primary, $liability->owner);
        });
    }

    /** @test */
    public function it_returns_liability_owner_if_spouse_applicant(): void
    {
        $secondaryPerson = $this->application->people->filter->isSpouse()->first();
        $secondaryPerson->liabilities()->delete();

        $newLiability = $secondaryPerson->liabilities()->save(
            NodifiLiability::factory()
                ->mortgageOwner()
                ->for(Application::factory()->has(Loan::factory()->consumerIndividual()))
                ->create()
        );

        tap(Liability::fromLiability($newLiability), function (Liability $liability) {
            $this->assertArrayHasKey('owner', $liability->toArray());
            $this->assertSame(Owner::CoBorrower, $liability->owner);
        });
    }

    /** @test */
    public function it_returns_liability_owner_as_joint(): void
    {
        $secondaryPerson = $this->application->people->filter->isSpouse()->first();
        $secondaryPerson->liabilities()->delete();
        $this->application->primaryApplicant()->liabilities()->delete();

        $sharedLiability = NodifiLiability::factory()
            ->mortgageOwner()
            ->for(Application::factory()->has(Loan::factory()->consumerIndividual()))
            ->create();

        $secondaryPerson->liabilities()->save($sharedLiability);
        $this->application->primaryApplicant()->liabilities()->save($sharedLiability);

        tap(Liability::fromLiability($sharedLiability), function (Liability $liability) {
            $this->assertArrayHasKey('owner', $liability->toArray());
            $this->assertSame(Owner::Joint, $liability->owner);
        });
    }
}
