<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Data\Quotes\QuoteSettingData;
use App\Http\Requests\Pages\ListApplicationsRequest;
use App\Models\Application\QuoteSetting;

class ListQuotes
{
    /**
     * @return \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\Data\Quotes\QuoteSettingData>
     */
    public function __invoke(ListApplicationsRequest $request, int $template = 0)
    {
        $quotes = QuoteSetting::with('owner')
            ->whereHas('owner', fn ($query) => $query->active()->accessible($request->user()))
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

        return QuoteSettingData::collection($quotes
            ->orderBy($request->sortField('created_at'), $request->sortOrder())
            ->paginate(
                perPage: $request->rowsPerPage,
                page: $request->page()
            )
        );
    }
}
