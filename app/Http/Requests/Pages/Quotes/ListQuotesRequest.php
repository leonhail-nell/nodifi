<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Quotes;

use App\Http\Requests\Pages\ListRequest;

class ListQuotesRequest extends ListRequest
{
    protected array $sortFields = ['created_at', 'updated_at'];

    protected $redirectRoute = 'inertia.quotes.index';
}
