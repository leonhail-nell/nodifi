<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Controllers;

use App\Crm\Collections\Data\Responses\CollectionRowData;
use App\Crm\Collections\Http\Requests\GetCollectionsRequest;
use Illuminate\Database\Eloquent\Builder;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetCollectionsController
{
    public function __invoke(
        GetCollectionsRequest $request,
    ) {
        return CollectionRowData::collect(
            $request
                ->authenticatedUser()
                ->defaultGroupOrFail()
                ->collections()
                ->when(
                    $request->has('sort'),
                    fn (Builder $query) => $query->orderBy($request->sortField(), $request->sortOrder()),
                    fn (Builder $query) => $query->orderBy('name')
                )
                ->when(
                    ! $request->boolean('showArchived'),
                    fn (Builder $query) => $query->whereNull('archived_at')
                )
                ->when(
                    $request->date('createdFrom'),
                    fn (Builder $query) => $query->where('created_at', '>=', $request->date('createdFrom'))
                )
                ->when(
                    $request->date('createdTo'),
                    fn (Builder $query) => $query->where('created_at', '<=', $request->date('createdTo'))
                )
                ->when(
                    $request->has('filter'),
                    fn (Builder $query) => $query->where(fn (Builder $query) => $query
                        ->orWhereRaw('LOWER(name) LIKE ?', ['%'.strtolower($request->input('filter') ?: '').'%'])
                    )
                )
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                ),
            PaginatedDataCollection::class
        );
    }
}
