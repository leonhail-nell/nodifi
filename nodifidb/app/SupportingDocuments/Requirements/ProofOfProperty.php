<?php

declare(strict_types=1);

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\RequiredDocument\ProofOfProperty\RatesNotice;
use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class ProofOfProperty extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->mergeWhen(($document = RatesNotice::fromRequirement($this))->isRequired(), $document);
    }
}
