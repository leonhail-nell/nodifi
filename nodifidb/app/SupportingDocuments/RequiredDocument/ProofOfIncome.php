<?php

namespace App\SupportingDocuments\RequiredDocument;

use App\SupportingDocuments\RequiredDocument\Concerns\IdentifiesCategory;

abstract class ProofOfIncome extends RequiredDocument
{
    use IdentifiesCategory;
}
