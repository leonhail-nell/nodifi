<?php

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Concerns\AssociatesOwnership;
use App\Nodifi\Lixi\Concerns\CreatesAssets;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability as LixiLiability;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\Security;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

class AssociateRealEstateAssets extends LixiAction
{
    use AssociatesOwnership;
    use CreatesAssets;

    public function execute(): void
    {
        collect($this->getPackage()->application()->realEstateAsset)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->reject(fn (RealEstateAsset $r) => blank(optional($r->primaryPurpose)->assetKind()))
            ->each(function (RealEstateAsset $realEstateAsset) {
                $asset = $this->createAssetResource($realEstateAsset);
                $lixiLiability = $this->liabilityFor($realEstateAsset);

                $ownership = $realEstateAsset->ownership();

                $this->associateOwnership($ownership, $asset);

                if ($lixiLiability) {
                    $liability = $this->createLiabilityResource($realEstateAsset, $lixiLiability);
                    $expense = $this->createExpenseResource($realEstateAsset, $lixiLiability);

                    $asset->liabilities()->attach($liability);
                    $asset->expenses()->attach($expense);

                    $expense->liabilities()->attach($liability);

                    $this->associateOwnership($ownership, $expense);
                    $this->associateOwnership($ownership, $liability);
                }
            });
    }

    private function createLiabilityResource(
        RealEstateAsset $realEstateAsset,
        ?LixiLiability $lixiLiability
    ): ?Liability {
        if (! $lixiLiability) {
            return null;
        }

        return $this->getApplication()->liabilities()->create(array_merge($lixiLiability->toNodifi(), [
            'kind_id' => $realEstateAsset->primaryPurpose->liabilityKind(),
            'liability_description' => collect([
                optional($realEstateAsset->primaryPurpose)->toNodifi(),
                optional($realEstateAsset->primaryUsage)->toNodifi(),
            ])->filter()->implode(' - '),
        ]));
    }

    private function createExpenseResource(
        RealEstateAsset $realEstateAsset,
        ?LixiLiability $lixiLiability
    ): ?Expense {
        if (! $lixiLiability) {
            return null;
        }

        return $this->getApplication()->expenses()->create([
            'kind_id' => $realEstateAsset->primaryPurpose->expenseKind(),
            'payment_amount' => $lixiLiability->monthlyRepaymentAmount(),
            'payment_frequency' => Frequency::monthly()->value,
            'financial_institution' => optional($lixiLiability->accountNumber)->financialInstitutionName(),
            'other_institution' => optional($lixiLiability->accountNumber)->otherFIName,
        ]);
    }

    private function liabilityFor(RealEstateAsset $realEstateAsset): ?LixiLiability
    {
        return collect($this->getPackage()->application()->liability ?? [])
            ->filter(function (LixiLiability $liability) use ($realEstateAsset) {
                return collect($liability->security ?? [])
                    ->filter(fn (Security $security) => $security->x_Security === $realEstateAsset->uniqueID)
                    ->isNotEmpty();
            })
            ->first();
    }
}
