<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Responses;

use App\Data\Data;
use App\Models\Application\DocumentCollectionSubject;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SubjectData extends Data
{
    public function __construct(
        public string $id,
        public bool $isForBusiness,
        public string $name,
        /** @var \App\DocumentCollection\Data\Responses\RequestedDocument[] $requestedDocuments */
        public array $requestedDocuments,
    ) {}

    public static function fromDocumentCollectionSubject(DocumentCollectionSubject $subject): self
    {
        return new self(
            id: $subject->person_id ?: $subject->business_id ?: '',
            isForBusiness: $subject->isForBusiness(),
            name: $subject->display_name,
            requestedDocuments: $subject
                ->documents
                ->map(RequestedDocument::fromDocumentCollectionDocument(...))
                ->all()
        );
    }
}
