<?php

declare(strict_types=1);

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
use Illuminate\Support\Collection;

class AssociateRealEstateAssets extends LixiAction
{
    use AssociatesOwnership;
    use CreatesAssets;

    public function execute(): void
    {
        $securities = $this->getPackage()->securities()->pluck('x_Security');

        collect($this->getPackage()->application()->realEstateAsset)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->reject(fn (RealEstateAsset $r) => blank($r->primaryPurpose?->assetKind()))
            ->reject(fn (RealEstateAsset $r) => $securities->contains($r->identifier()))
            ->each(function (RealEstateAsset $realEstateAsset) {
                $asset = $this->createAssetResource($realEstateAsset);
                $lixiLiabilities = $this->liabilityFor($realEstateAsset);

                $ownership = $realEstateAsset->ownership();

                $this->associateOwnership($ownership, $asset);

                $lixiLiabilities->each(function (LixiLiability $lixiLiability) use ($asset, $realEstateAsset, $ownership) {
                    $liability = $this->createLiabilityResource($realEstateAsset, $lixiLiability);
                    $expense = $this->createExpenseResource($realEstateAsset, $lixiLiability);

                    $asset->liabilities()->attach($liability);
                    $this->associateOwnership($ownership, $liability);

                    if (filled($expense)) {
                        $asset->expenses()->attach($expense);
                        $expense->liabilities()->attach($liability);
                        $asset->address?->expenses()->save($expense);
                        $this->associateOwnership($ownership, $expense);
                    }
                });
            });
    }

    private function createLiabilityResource(
        RealEstateAsset $realEstateAsset,
        ?LixiLiability $lixiLiability,
    ): ?Liability {
        if (! $lixiLiability) {
            return null;
        }

        return $this->getApplication()->liabilities()->create(array_merge($lixiLiability->toNodifi(), [
            'kind_id' => $realEstateAsset->primaryPurpose->liabilityKind(),
            'liability_description' => collect([
                $realEstateAsset->primaryPurpose?->toNodifi(),
                $realEstateAsset->primaryUsage?->toNodifi(),
            ])->filter()->implode(' - '),
        ]));
    }

    private function createExpenseResource(
        RealEstateAsset $realEstateAsset,
        ?LixiLiability $lixiLiability,
    ): ?Expense {
        if (! $lixiLiability) {
            return null;
        }

        return $this->getApplication()->expenses()->create([
            'kind_id' => $realEstateAsset->primaryPurpose->expenseKind(),
            'payment_amount' => $lixiLiability->monthlyRepaymentAmount(),
            'payment_frequency' => Frequency::monthly()->value,
            'financial_institution' => $lixiLiability->accountNumber?->financialInstitutionName(),
            'other_institution' => $lixiLiability->accountNumber?->otherFinancialInstitutionName(),
        ]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Nodifi\Lixi\Resources\Package\Content\Application\Liability>
     */
    private function liabilityFor(RealEstateAsset $realEstateAsset): Collection
    {
        return collect($this->getPackage()->application()->liability ?? [])
            ->filter(function (LixiLiability $liability) use ($realEstateAsset) {
                return collect($liability->security ?? [])
                    ->filter(fn (Security $security) => $security->x_Security === $realEstateAsset->uniqueID)
                    ->isNotEmpty();
            });
    }
}
