<?php

namespace App\SupportingDocuments\Requirements;

use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds\Asset as AssetKind;
use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class ProofOfProperty extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->when(
                $this->requiresRatesNotice(),
                fn (Collection $requirements) => $requirements->merge($this->require('ratesNotice'))
            );
    }

    protected function requiresRatesNotice(): bool
    {
        return $this->person->assets->where(fn (Asset $asset) => in_array($asset->kind_id, [
            AssetKind::ownerOccupied(),
            AssetKind::investmentProperty(),
        ]))->isNotEmpty();
    }
}
