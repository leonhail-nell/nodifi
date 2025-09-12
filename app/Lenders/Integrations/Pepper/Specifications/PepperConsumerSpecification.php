<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Specifications;

use App\Lenders\Integrations\Pepper\Specifications\Consumer\ApplicantSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\ApplicationSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\AssetSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\EmploymentSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\IncomeSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\LiabilitySpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\LivingExpensesSpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\OccupancySpecification;
use App\Lenders\Integrations\Pepper\Specifications\Consumer\PurchaseSpecification;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Contracts;
use App\Nodifi\Support\Specifications\Specification;

class PepperConsumerSpecification extends Specification
{
    public function __construct(
        private Application $application,
    ) {}

    public function run(): array
    {
        return (new ApplicationSpecification($this->application))
            ->and(new LivingExpensesSpecification($this->application))
            ->and($this->purchaseSpecifications())
            ->and($this->primaryApplicantSpecifications())
            ->and($this->secondaryPersonSpecifications())
            ->run();
    }

    public function primaryApplicantSpecifications(): ?Contracts\Specification
    {
        if (is_null($person = $this->application->primaryApplicant())) {
            return null;
        }

        return (new ApplicantSpecification($person))
            ->and($person
                ->occupancies
                ->map(fn ($occupancy) => new OccupancySpecification($occupancy))
            )
            ->and($person
                ->employments
                ->map(fn ($employment) => new EmploymentSpecification($employment))
            )
            ->and($person
                ->incomes
                ->filter->isCurrent()
                ->map(fn ($income) => new IncomeSpecification($income))
            )
            ->and($person
                ->assets
                ->map(fn ($asset) => new AssetSpecification($asset))
            )
            ->and($person
                ->liabilities
                ->map(fn ($liability) => new LiabilitySpecification($liability))
            );
    }

    private function purchaseSpecifications(): ?Contracts\Specification
    {
        if (is_null($purchase = $this->application->primaryPurchase())) {
            return null;
        }

        return new PurchaseSpecification($purchase);
    }

    private function secondaryPersonSpecifications(): ?Contracts\Specification
    {
        if (is_null($person = $this->application->secondaryPerson())) {
            return null;
        }

        return (new ApplicantSpecification($person))
            ->and($person
                ->occupancies
                ->map(fn ($occupancy) => new OccupancySpecification($occupancy))
            )
            ->and($person
                ->employments
                ->map(fn ($employment) => new EmploymentSpecification($employment))
            )
            ->if($person->isBorrower(), $person
                ->incomes
                ->filter->isCurrent()
                ->map(fn ($income) => new IncomeSpecification($income))
            )
            ->and($person
                ->assets
                ->map(fn ($asset) => new AssetSpecification($asset))
            )
            ->and($person
                ->liabilities
                ->map(fn ($liability) => new LiabilitySpecification($liability))
            );
    }
}
