<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Actions\Users\GetAccessibleUsers;
use App\Models\Application\QuoteSetting;
use Auth;

class DeleteQuote
{
    public function __construct(private GetAccessibleUsers $getAccessibleUsers)
    {
    }

    public function __invoke(QuoteSetting $quote): void
    {
        abort_unless(
            $this
                ->getAccessibleUsers
                ->__invoke(Auth::user())
                ->toCollection()
                ->pluck('id')
                ->contains($quote->user_id) || Auth::user()->id === $quote->user_id,
            403
        );

        $quote->delete();
    }
}
