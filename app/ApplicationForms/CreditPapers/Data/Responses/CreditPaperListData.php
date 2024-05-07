<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\Data\Data;
use App\Models\Application\CreditPaper;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CreditPaperListData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $isDraft,
        public ?DateTimeImmutable $generatedAt,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
        public string $updatedBy,
    ) {
    }

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new static(
            id: $creditPaper->id,
            name: $creditPaper->name ?: 'Credit Paper',
            isDraft: $creditPaper->isDraft(),
            generatedAt: $creditPaper->generated_at,
            createdAt: $creditPaper->created_at,
            updatedAt: $creditPaper->updated_at,
            updatedBy: $creditPaper->user->name ?: 'User',
        );
    }
}
