<?php

namespace App\Nodifi\BrokerBible\Parsers\LowDoc;

use App\Nodifi\BrokerBible\Parsers\LowDoc;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Commercial extends LowDoc
{
    protected function parseFacets(array $record): Collection
    {
        return collect($record)
            ->except(['lender'])
            ->groupBy(fn ($value, $key) => Str::before($key, '-summary'))
            ->map(fn ($facet, $type) => [
                'applicant_type' => $this->applicantType(),
                'loan_type' => 'No Doc',
                'name' => data_get(
                    $this->headers->first(fn (array $header): bool => $header['slug'] === $type),
                    'name'
                ),
                'type' => $type,
                'label' => trim($facet[0] ?? '') ?: null,
                'summary' => trim($facet[1] ?? '') ?: null,
            ])
            ->values();
    }
}
