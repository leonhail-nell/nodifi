<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Data\Responses;

use App\Models\Application\Note;
use DateTimeImmutable;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicationNoteData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $subject,
        public readonly string $message,
        public readonly string $createdBy,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'Y-m-d H:i:s')]
        public readonly ?DateTimeImmutable $createdAt,
    ) {}

    public static function fromNote(Note $note): self
    {
        return new self(
            id: $note->id,
            subject: $note->subject ?? '',
            message: $note->content ?? '',
            createdBy: $note->createdBy->name ?? '',
            createdAt: $note->created_at,
        );
    }
}
