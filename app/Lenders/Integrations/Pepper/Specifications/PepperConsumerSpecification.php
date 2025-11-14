<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications;

use App\Lenders\Integrations\Pepper\Specifications\Consumer\ApplicantSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\ApplicationSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\AssetSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\EmploymentSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\ExpenseSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\IncomeSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\LiabilitySpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\LivingExpensesSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\NonBorrowerSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\OccupancySpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\PurchaseSpecification;
use App\Lenders\Integrations\Pepper\Support as Pepper;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Specification;

class PepperConsumerSpecification extends Specification
{
    public function __construct(
        private Application $application,
    ) {}

    public function run(): array
    {
        $purchase = $this->application->primaryPurchase();

        $primaryApplicant = $this->application->primaryApplicant();

        $secondaryPerson = $this->application->secondaryPerson();

        $pepperApplication = new Pepper\Application($this->application);

        return new ApplicationSpecification($this->application)
            ->and(new LivingExpensesSpecification($this->application))
            ->and($this
                ->application
                ->peopleOnPartTree()
                ->flatMap->expenses
                ->unique->id
                ->filter->hasKind(
                    ...$pepperApplication->housingExpenseKinds(),
                )
                ->map(fn ($expense) => new ExpenseSpecification($expense))
            )
            ->if(filled($purchase), function () use ($purchase) {
                /** @var \App\Models\Application\Purchase $purchase */
                return new PurchaseSpecification($purchase);
            })
            ->if(filled($primaryApplicant), function () use ($primaryApplicant) {
                /** @var \App\Models\Application\Person $primaryApplicant */
                return new ApplicantSpecification($primaryApplicant)
                    ->and($primaryApplicant
                        ->occupancies
                        ->map(fn ($occupancy) => new OccupancySpecification($occupancy))
                    )
                    ->and($primaryApplicant
                        ->employments
                        ->map(fn ($employment) => new EmploymentSpecification($employment))
                    )
                    ->and($primaryApplicant
                        ->incomes
                        ->reject->isPrevious()
                        ->map(fn ($income) => new IncomeSpecification($income))
                    )
                    ->and($primaryApplicant
                        ->assets
                        ->map(fn ($asset) => new AssetSpecification($asset))
                    )
                    ->and($primaryApplicant
                        ->liabilities
                        ->map(fn ($liability) => new LiabilitySpecification($liability))
                    );
            })
            ->if(filled($secondaryPerson) && $secondaryPerson->isApplicant(), function () use ($secondaryPerson) {
                /** @var \App\Models\Application\Person $secondaryPerson */
                return (new ApplicantSpecification($secondaryPerson))
                    ->and($secondaryPerson
                        ->occupancies
                        ->map(fn ($occupancy) => new OccupancySpecification($occupancy))
                    )
                    ->and($secondaryPerson
                        ->employments
                        ->map(fn ($employment) => new EmploymentSpecification($employment))
                    )
                    ->and($secondaryPerson
                        ->incomes
                        ->filter->isCurrent()
                        ->map(fn ($income) => new IncomeSpecification($income))
                    )
                    ->and($secondaryPerson
                        ->assets
                        ->map(fn ($asset) => new AssetSpecification($asset))
                    )
                    ->and($secondaryPerson
                        ->liabilities
                        ->map(fn ($liability) => new LiabilitySpecification($liability))
                    );
            })
            ->if(filled($secondaryPerson) && $secondaryPerson->isNonBorrower(), function () use ($secondaryPerson) {
                /** @var \App\Models\Application\Person $secondaryPerson */
                return new NonBorrowerSpecification($secondaryPerson)
                    ->and($secondaryPerson
                        ->incomes
                        ->filter->isCurrent()
                        ->map(fn ($income) => new IncomeSpecification($income))
                    );
            })
            ->run();
    }
}
