<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Responses;

use App\Data\Data;
use App\Models\Application\DocumentCollectionRequest;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ExistingRequestData extends Data
{
    public function __construct(
        public int $id,
        public string $link,
        public bool $viaPhone,
        /** @var \App\DocumentCollection\Data\Responses\SubjectData[] $subjects */
        public array $subjects,
    ) {}

    public static function fromDocumentCollectionRequest(DocumentCollectionRequest $request): self
    {
        return new self(
            id: $request->id,
            link: $request->public_link,
            viaPhone: $request->via_phone ?? false,
            subjects: $request
                ->subjects
                ->map(SubjectData::fromDocumentCollectionSubject(...))
                ->all()
        );
    }
}
