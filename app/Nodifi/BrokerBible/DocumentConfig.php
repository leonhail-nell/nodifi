<?php

declare(strict_types=1);

namespace App\Nodifi\BrokerBible;

use App\Nodifi\BrokerBible\Enums\Category;
use App\Nodifi\BrokerBible\Enums\Industry;

readonly class DocumentConfig
{
    public ?string $type;

    public function __construct(
        public string $documentId,
        public string $sheetId,
        ?string $type = null,
        public ?string $path = null,
        public ?Category $category = null,
        public ?Industry $industry = null,
    ) {
        $this->type = $type ?: Parser::CONSUMER_SECURED;
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public static function fromArray(array $config): self
    {
        return new self(
            documentId: (string) $config['document_id'],
            sheetId: (string) $config['id'],
            type: $config['type'],
            category: $config['category'] ?? null,
            industry: $config['industry'] ?? null,
        );
    }

    public function filename(): string
    {
        return match (true) {
            $this->category && $this->industry => "bible-{$this->type}-{$this->category->slug()}-{$this->industry->slug()}.csv",
            default => "bible-{$this->type}.csv",
        };
    }

    public function url(): string
    {
        return "https://docs.google.com/spreadsheets/d/{$this->documentId}/export?format=csv&gid={$this->sheetId}";
    }
}
