<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Requests;

abstract class SearchByNumber extends SearchRequest
{
    public function defaultQuery(): array
    {
        return [
            'searchString' => $this->searchTerm,
            'includeHistoricalDetails' => 'Y',
        ];
    }
}
