<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts;

use App\MyCRM\Data;

final class ContactSearchData extends Data
{
    /**
     * @param  \App\MyCRM\Data\Contacts\ContactResultData[]  $results
     */
    public function __construct(
        public int $totalCount,
        public array $results = [],
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            totalCount: $parameters['totalCount'] ?? 0,
            results: array_map(ContactResultData::fromArray(...), $parameters['results'] ?? []),
        );
    }
}
