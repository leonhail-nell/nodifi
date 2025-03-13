<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use RuntimeException;

final class CreateCommercialSoleTraderApplication extends BaseCreateApplication
{
    public function __invoke(string $groupId, string $ownerId, ProductType $productType = ProductType::ChattelMortgageSSA): Application
    {
        throw_unless(
            $productType->isForBusinessPurposes(),
            new RuntimeException('Unsupported product type for commercial sole trader application.')
        );

        $application = $this->createEmptyApplication($groupId, $ownerId);

        $this->attachLoanWithProductType(
            $application,
            Kinds\Loan::soleTrader(),
            $productType
        );

        AddApplicationPart::make($application)
            ->add($this->attachPerson($application, Kinds\Person::individual()))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        return $this->completeApplicationCreation($application);
    }
}
