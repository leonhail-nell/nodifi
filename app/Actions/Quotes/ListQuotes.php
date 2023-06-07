<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Actions\Users\GetAccessibleUsers;
use App\Data\Quotes\QuoteSettingData;
use App\Http\Requests\Pages\Quotes\ListQuotesRequest;
use App\Models\Application\QuoteSetting;

class ListQuotes
{
    public function __construct(private GetAccessibleUsers $getAccessibleUsers)
    {
    }

    /**
     * @return \Spatie\LaravelData\PaginatedDataCollection<array-key, \App\Data\Quotes\QuoteSettingData>
     */
    public function __invoke(ListQuotesRequest $request)
    {
        $quotes = QuoteSetting::with('owner')
            ->whereHas('owner', fn ($query) => $query->active())
            ->whereIn('user_id', $this->getAccessibleUsers->__invoke($request->user())->toCollection()->pluck('id'))
            ->where(fn ($query) => $query
                ->where('template', 0)
                ->orWhereNull('template')
            );

        if ($request->filled('filter')) {
            $quotes->where('name', 'like', '%'.$request->input('filter').'%');
        }

        if ($request->filled('user')) {
            $quotes->where('user_id', $request->input('user'));
        }

        return QuoteSettingData::collection($quotes
            ->orderBy($request->sortField('created_at'), $request->sortOrder())
            ->paginate(
                perPage: $request->perPage(),
                page: $request->page()
            )
        );
    }
}
