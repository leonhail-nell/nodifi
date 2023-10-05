<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

abstract class SearchRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $searchTerm,
    ) {
    }
}
