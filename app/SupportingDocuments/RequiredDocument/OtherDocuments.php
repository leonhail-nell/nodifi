<?php

namespace App\SupportingDocuments\RequiredDocument;

use App\SupportingDocuments\RequiredDocument\Concerns\IdentifiesCategory;

abstract class OtherDocuments extends RequiredDocument
{
    use IdentifiesCategory;
}
