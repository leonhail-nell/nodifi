<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Quotes;

use App\Http\Requests\Pages\ListApplicationsRequest;

class ListQuotesRequest extends ListApplicationsRequest
{
    protected $redirectRoute = 'inertia.quotes.index';
}
