<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Responses;

use App\Data\Data;
use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\DocumentCollectionDocument;

class RequestedDocument extends Data
{
    public function __construct(
        public int $id,
        public DocumentType $type,
        public string $name,
        public string $description,
    ) {}

    public static function fromDocumentCollectionDocument(DocumentCollectionDocument $document): self
    {
        return new self(
            id: $document->id,
            type: $document->type,
            name: $document->name ?: '',
            description: $document->description ?: '',
        );
    }
}
