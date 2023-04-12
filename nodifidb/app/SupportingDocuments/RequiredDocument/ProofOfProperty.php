<?php

namespace App\SupportingDocuments\RequiredDocument;

use App\SupportingDocuments\RequiredDocument\Concerns\IdentifiesCategory;

abstract class ProofOfProperty extends RequiredDocument
{
    use IdentifiesCategory;
}
