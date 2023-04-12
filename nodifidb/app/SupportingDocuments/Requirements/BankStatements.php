<?php

declare(strict_types=1);

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\RequiredDocument\BankStatement\BankStatement;
use App\SupportingDocuments\RequiredDocument\BankStatement\CentrelinkStatement;
use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class BankStatements extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->mergeWhen(($document = CentrelinkStatement::fromRequirement($this))->isRequired(), $document)
            ->mergeWhen(($document = BankStatement::fromRequirement($this))->isRequired(), $document);
    }
}
