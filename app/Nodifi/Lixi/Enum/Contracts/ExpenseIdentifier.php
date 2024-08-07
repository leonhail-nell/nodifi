<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum\Contracts;

interface ExpenseIdentifier
{
    public function isAccommodationExpense(): bool;
}
