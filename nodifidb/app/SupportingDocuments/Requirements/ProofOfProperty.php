<?php

declare(strict_types=1);

namespace App\SupportingDocuments\Requirements;

use App\Models\Application\Asset;
use App\SupportingDocuments\RequiredDocument\ProofOfProperty\RatesNotice;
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
            ->mergeWhen(($document = RatesNotice::make($this->asset))->isRequired(), $document);
    }
}
