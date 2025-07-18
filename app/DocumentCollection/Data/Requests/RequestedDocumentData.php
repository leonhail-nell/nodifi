<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Requests;

use App\DocumentCollection\Enums\DocumentType;

final readonly class RequestedDocumentData
{
    public function __construct(
        public DocumentType $type,
        public string $name,
        public string $description,
    ) {}

    public static function fromPersistDocumentCollectionRequest(array $requestedDocument): self
    {
        return new self(
            type: DocumentType::from($requestedDocument['type']),
            name: $requestedDocument['name'] ?? '',
            description: $requestedDocument['description'] ?? '',
        );
    }
}
