<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\HouseholdResults\HouseholdTotalAdditionalLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\HouseholdResults\HouseholdTotalBasicLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\HouseholdResults\HouseholdTotalSystemCalculatedExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\HouseholdResults\HouseholdTotalSystemCalculatedLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\HouseholdResults\HouseholdTotalUserStatedLivingExpenses;

class HouseholdResults extends LixiDataTransferObject
{
    public ?HouseholdTotalAdditionalLivingExpenses $householdTotalAdditionalLivingExpenses;

    public ?HouseholdTotalBasicLivingExpenses $householdTotalBasicLivingExpenses;

    public ?HouseholdTotalSystemCalculatedExpenses $householdTotalSystemCalculatedExpenses;

    public ?HouseholdTotalSystemCalculatedLivingExpenses $householdTotalSystemCalculatedLivingExpenses;

    public ?HouseholdTotalUserStatedLivingExpenses $householdTotalUserStatedLivingExpenses;

    public ?string $x_Household;

    public function references(): array
    {
        return [
            'x_Household',
        ];
    }
}
