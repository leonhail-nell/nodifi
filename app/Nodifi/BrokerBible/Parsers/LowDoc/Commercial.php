<?php

namespace App\Nodifi\BrokerBible\Parsers\LowDoc;

use App\Nodifi\BrokerBible\Parsers\LowDoc;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Commercial extends LowDoc
{
    protected function parseFacets(array $record): Collection
    {
        $loanType = Arr::get($record, 'application-type');

        return collect($record)
            ->except(['lender', 'application-type', 'application-type-summary'])
            ->groupBy(fn ($value, $key) => Str::before($key, '-summary'))
            ->map(fn ($facet, $type) => [
                'applicant_type' => $this->applicantType(),
                'loan_type' => $loanType,
                'type' => $type,
                'label' => trim($facet[0] ?? '') ?: null,
                'summary' => trim($facet[1] ?? '') ?: null,
            ])
            ->values();
    }
}
