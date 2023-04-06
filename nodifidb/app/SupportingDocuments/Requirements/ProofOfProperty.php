<?php

declare(strict_types=1);

namespace App\SupportingDocuments\Requirements;

use App\Models\Application\Asset;
use App\Nodifi\Enum\Kinds\Asset as AssetKind;
use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class ProofOfProperty extends Requirement
{
    public function __construct(
        protected Asset $asset,
        protected ?Collection $documents = null
    ) {
        $this->documents ??= collect();
    }

    public function prefix(): string
    {
        return "asset_{$this->asset->id}";
    }

    public function requirements(): Collection
    {
        return collect()
            ->mergeWhen($this->requiresRatesNotice(), $this->require('ratesNotice'));
    }

    protected function requiresRatesNotice(): bool
    {
        return in_array($this->asset->asset_kind, [
            AssetKind::ownerOccupied(),
            AssetKind::investmentProperty(),
        ]);
    }
}
