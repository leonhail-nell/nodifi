<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Loan;
use Spatie\DataTransferObject\DataTransferObject;

final class CommentTexts extends DataTransferObject
{
    public string $commentTextComment;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            'commentTextComment' => $loan->submission_comments,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(parent::toArray(), 'snake');
    }
}
