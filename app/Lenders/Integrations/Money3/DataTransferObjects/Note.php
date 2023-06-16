<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Models\Application\Loan;

final class Note extends DataTransferObject
{
    public string $noteBody;

    public string $noteSubject = 'Submission Note';

    public static function fromModel(Loan $loan): self
    {
        return new self([
            'noteBody' => $loan->submission_comments,
        ]);
    }
}
