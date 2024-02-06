<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Actions\Users\GetAccessibleUsers;
use App\Models\Application\QuoteSetting;

class DeleteQuote
{
    public function __construct(private GetAccessibleUsers $getAccessibleUsers)
    {
    }

    public function __invoke(QuoteSetting $quote): void
    {
        $quote->delete();
    }
}
