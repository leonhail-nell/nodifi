<?php

declare(strict_types=1);

namespace App\Quotes\Actions;

use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Calculator;
use App\Models\Application\QuoteSetting;
use App\Quotes\Data\StandaloneQuoteIndexData;
use App\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;

class ListStandaloneQuotes
{
    public function __invoke(
        User $user,
        ?string $filter = null,
        int $page = 0,
        int $rowsPerPage = 10,
    ): LengthAwarePaginator {
        $loanCalculatorQuery = Calculator::with('user')
            ->when(filled($filter), fn ($query) => $query->whereRaw(
                sql: 'lower(json_unquote(json_extract(`input`, \'$."data"."name"\'))) like ?',
                bindings: ['%'.strtolower($filter ?: '').'%'],
            ))
            ->select(['id', 'created_at'])
            ->where('type', CalculatorType::AmortisationCalculator)
            ->standalone()
            ->accessible($user)
            ->toBase();

        $lenderComparisonQuery = QuoteSetting::with('owner')
            ->when(filled($filter), fn ($query) => $query->whereRaw(
                sql: 'lower(`name`) like ?',
                bindings: ['%'.strtolower($filter ?: '').'%'],
            ))
            ->select(['id', 'created_at'])
            ->standalone()
            ->accessible($user)
            ->toBase();

        /** @var \Illuminate\Contracts\Pagination\LengthAwarePaginator $paginated */
        $paginated = $loanCalculatorQuery
            ->union($lenderComparisonQuery)
            ->orderByDesc('created_at')
            ->paginate(
                perPage: $rowsPerPage,
                columns: ['id', 'created_at'],
                page: $page + 1,
            );

        $loanCalculators = Calculator::with('user')
            ->find(Arr::pluck($paginated->items(), 'id'))
            ->map(StandaloneQuoteIndexData::fromCalculator(...));

        $quotes = QuoteSetting::with('owner')
            ->find(Arr::pluck($paginated->items(), 'id'))
            ->map(StandaloneQuoteIndexData::fromQuoteSetting(...));

        return new LengthAwarePaginator(
            items: collect($paginated->items())->map(
                fn ($item) => $loanCalculators->firstWhere('id', $item->id) ?: $quotes->firstWhere('id', $item->id)
            ),
            total: $paginated->total(),
            perPage: $paginated->perPage(),
            currentPage: $paginated->currentPage(),
        );
    }
}
