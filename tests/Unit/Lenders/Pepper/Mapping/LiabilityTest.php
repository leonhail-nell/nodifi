<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Serviceability\Liability;
use App\Lenders\Integrations\Pepper\Enum\Owner;
use App\Models\Application\Application;
use App\Models\Application\Liability as NodifiLiability;
use App\Models\Application\Loan;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

uses(ApplicationSubmission::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Submission', 'Lenders-Pepper', 'Lenders-Pepper-Mapping');

it('correctly sets external identifier', function () {
    $libilityModel = NodifiLiability::factory()
        ->for(Application::factory()->has(Loan::factory()->consumerIndividual()))
        ->create();

    tap(Liability::fromLiability($libilityModel), function (Liability $libility) use ($libilityModel) {
        $this->assertNotEmpty($libility->liabilityId);
        $this->assertSame($libilityModel->external_identifier, $libility->liabilityId);
    });
});

it('returns liability owner if primary applicant', function () {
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
});

it('returns liability owner if spouse applicant', function () {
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
});

it('returns liability owner as joint', function () {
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
});
