<?php

namespace App\SupportingDocuments\RequiredDocument\OtherDocuments;

use App\SupportingDocuments\RequiredDocument\OtherDocuments as BaseOtherDocument;

class OtherDocument extends BaseOtherDocument
{
    public function isRequired(): bool
    {
        return true;
    }

    public function key(): string
    {
        return 'other_document.otherDocument';
    }
}
