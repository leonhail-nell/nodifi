<?php

declare(strict_types=1);

namespace App\Crm\Data\Responses;

use App\Data\Data;
use App\Models\Application\Note;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class NoteData extends Data
{
    public function __construct(
        public string $id,
        public string $subject,
        public string $content,
        public string $createdBy,
        public string $updatedBy,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:sP')]
        public ?CarbonInterface $createdAt,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:sP')]
        public ?CarbonInterface $updatedAt,
    ) {}

    public static function fromNote(Note $note): self
    {
        return new self(
            id: $note->id,
            subject: $note->subject ?: '',
            content: $note->html_content ?: '',
            createdBy: $note->createdBy->name ?: '',
            updatedBy: $note->updatedBy?->name ?: '',
            createdAt: $note->created_at,
            updatedAt: $note->updated_at,
        );
    }
}
