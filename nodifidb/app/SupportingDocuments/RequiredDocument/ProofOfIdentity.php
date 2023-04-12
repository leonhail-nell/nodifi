<?php

namespace App\SupportingDocuments\RequiredDocument;

use App\SupportingDocuments\RequiredDocument\Concerns\IdentifiesCategory;

abstract class ProofOfIdentity extends RequiredDocument
{
    use IdentifiesCategory;
}
