<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use RuntimeException;

final class CreateBusinessApplication extends BaseCreateApplication
{
    public function __construct(
        protected CreateEntityScorecard $createEntityScorecard,
    ) {}

    public function __invoke(string $groupId, string $ownerId, ProductType $productType = ProductType::ChattelMortgageSSA): Application
    {
        throw_unless(
            $productType->isForBusinessPurposes(),
            new RuntimeException('Unsupported product type for commercial company application.')
        );

        $application = $this->createEmptyApplication($groupId, $ownerId);

        $this->attachLoanWithProductType(
            $application,
            Kinds\Loan::company(),
            $productType
        );

        AddApplicationPart::make($application)
            ->add($business = Business::create([
                'kind_id' => Kinds\Business::company(),
            ]))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $this->createEntityScorecard->__invoke(
            entity: $business,
        );

        return $this->completeApplicationCreation($application);
    }
}
