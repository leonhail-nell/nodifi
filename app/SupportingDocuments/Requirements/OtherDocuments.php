<?php

declare(strict_types=1);

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\RequiredDocument\OtherDocuments\OtherDocument;
use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class OtherDocuments extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->pushWhen(($document = OtherDocument::fromRequirement($this))->isRequired(), $document);
    }
}
