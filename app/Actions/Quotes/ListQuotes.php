<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Data\Quotes\QuoteSettingData;
use App\Http\Requests\Pages\ListApplicationsRequest;
use App\Models\Application\QuoteSetting;
use Spatie\LaravelData\PaginatedDataCollection;

class ListQuotes
{
    /**
     * @return \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\Data\Quotes\QuoteSettingData>
     */
    public function __invoke(ListApplicationsRequest $request, int $template = 0)
    {
        $quotes = QuoteSetting::with('owner')
            ->standalone()
            ->accessible($request->user())
            ->where(fn ($query) => $query
                ->when($template,
                    fn ($query, $template) => $query->where('template', $template),
                    fn ($query, $template) => $query->where('template', $template)->orWhereNull('template'))
            );

        if (filled($request->nameFilter())) {
            $quotes->where('name', 'like', '%'.$request->nameFilter().'%');
        }

        if (filled($request->userFilter())) {
            $quotes->where('user_id', $request->userFilter());
        }

        return QuoteSettingData::collect($quotes
            ->orderBy($request->sortField('created_at'), $request->sortOrder())
            ->paginate(
                perPage: $request->rowsPerPage,
                page: $request->page()
            ), PaginatedDataCollection::class);
    }
}
