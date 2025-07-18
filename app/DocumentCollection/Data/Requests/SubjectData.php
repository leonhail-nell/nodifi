<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Requests;

final readonly class SubjectData
{
    public function __construct(
        public string $id,
        /** @var \App\DocumentCollection\Data\Requests\RequestedDocumentData[] $requestedDocuments */
        public array $requestedDocuments,
    ) {}

    public static function fromPersistDocumentCollectionRequest(array $subject): self
    {
        return new self(
            id: $subject['id'],
            requestedDocuments: array_map(
                RequestedDocumentData::fromPersistDocumentCollectionRequest(...),
                $subject['requestedDocuments']
            )
        );
    }
}
