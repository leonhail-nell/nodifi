<?php

namespace App\SupportingDocuments\RequiredDocument;

use App\SupportingDocuments\RequiredDocument\Concerns\IdentifiesCategory;

abstract class BankStatement extends RequiredDocument
{
    use IdentifiesCategory;
}
