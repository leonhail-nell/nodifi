<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Models\Application\QuoteSetting;

class DeleteQuote
{
    public function __invoke(QuoteSetting $quote): void
    {
        $quote->delete();
    }
}
