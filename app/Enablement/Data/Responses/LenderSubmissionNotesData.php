<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Models\Application\Loan;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LenderSubmissionNotesData extends Data
{
    public function __construct(
        public ?string $lenderNotes,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        return new self(
            lenderNotes: $loan->submission_comments,
        );
    }
}
