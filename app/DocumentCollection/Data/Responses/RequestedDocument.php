<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Responses;

use App\Data\Data;
use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\DocumentCollectionDocument;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class RequestedDocument extends Data
{
    /**
     * @param  string[]  $files
     */
    public function __construct(
        public int $id,
        public DocumentType $type,
        public string $name,
        public string $description,
        public array $files = [],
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

    /**
     * @param  string[]  $files
     */
    public function withFiles(array $files): self
    {
        return new self(
            id: $this->id,
            type: $this->type,
            name: $this->name,
            description: $this->description,
            files: $files,
        );
    }
}
