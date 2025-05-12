<?php

declare(strict_types=1);

namespace App\Quotes\Actions;

use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Calculator;
use App\Models\Application\QuoteSetting;
use App\Quotes\Data\StandaloneQuoteIndexData;
use App\User;
use Illuminate\Pagination\LengthAwarePaginator;

class ListStandaloneQuotes
{
    public function __invoke(
        User $user,
        ?string $filter = null,
        int $page = 0,
        int $rowsPerPage = 10,
    ): LengthAwarePaginator {
        $loanCalculator = Calculator::with('user')
            ->where('type', CalculatorType::AmortisationCalculator)
            ->standalone()
            ->accessible($user)
            ->get()
            ->map(StandaloneQuoteIndexData::fromCalculator(...))
            ->values();

        $quotes = QuoteSetting::with('owner')
            ->standalone()
            ->accessible($user)
            ->get()
            ->map(StandaloneQuoteIndexData::fromQuoteSetting(...))
            ->values();

        $slicedResults = ($data = collect($quotes)->merge($loanCalculator))
            ->sortByDesc('createdAt')
            ->when(filled($filter),
                fn ($result) => $result->filter(fn ($item) => str_contains(strtolower($item->name), strtolower($filter ?: '')))
            )
            ->slice(($page) * $rowsPerPage, $rowsPerPage)
            ->values();

        return new LengthAwarePaginator(
            $slicedResults,
            $data->count(),
            $rowsPerPage,
            $page + 1,
        );
    }
}
