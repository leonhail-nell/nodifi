<?php

declare(strict_types=1);

namespace App\Actions\Applications\Templates;

use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

final class CreateIndividualApplication extends BaseCreateApplication
{
    public function __invoke(string $groupId, string $ownerId, ProductType $productType): Application
    {
        $application = $this->createEmptyApplication($groupId, $ownerId);

        $this->attachLoanWithProductType(
            $application,
            $productType->isForBusinessPurposes()
                ? Kinds\Loan::soleTrader()
                : Kinds\Loan::individual(),
            $productType
        );

        AddApplicationPart::make($application)
            ->add(Person::create([
                'kind_id' => Kinds\Person::individual(),
            ]))
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        return $this->completeApplicationCreation($application);
    }
}
