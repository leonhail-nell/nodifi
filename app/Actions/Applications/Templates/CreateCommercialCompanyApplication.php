<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use RuntimeException;

final class CreateCommercialCompanyApplication extends BaseCreateApplication
{
    public function __invoke(string $groupId, string $ownerId, bool $triggerCreated = true, ProductType $productType = ProductType::ChattelMortgageSSA): Application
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
            ->add($this->attachBusiness($application, Kinds\Business::company()))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        return $this->completeApplicationCreation($application, $triggerCreated);
    }
}
