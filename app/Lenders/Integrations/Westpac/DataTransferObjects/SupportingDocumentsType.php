<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

final class SupportingDocumentsType extends DataTransferObject
{
    public string $UniqueID;

    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\SupportingDocumentType[]|null */
    public ?array $supportingDocument;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
