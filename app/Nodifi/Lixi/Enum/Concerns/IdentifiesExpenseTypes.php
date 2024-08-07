<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum\Concerns;

use App\Nodifi\Lixi\Enum\HousingStatus;
use App\Nodifi\Lixi\Enum\OtherCommitmentCategory;

trait IdentifiesExpenseTypes
{
    public function isAccommodationExpense(): bool
    {
        return $this->equals(
            OtherCommitmentCategory::board(),
            OtherCommitmentCategory::rent(),
            ...HousingStatus::cases()
        );
    }
}
