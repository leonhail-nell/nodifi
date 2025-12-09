<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Controllers;

use App\Crm\Collections\Data\Responses\CollectionRowData;
use App\Crm\Collections\Enum\CollectionListView;
use App\Crm\Collections\Http\Requests\GetCollectionsRequest;
use App\Exceptions\UserException;
use Illuminate\Database\Eloquent\Builder;

final readonly class GetCollectionsController
{
    public function __invoke(
        GetCollectionsRequest $request,
    ) {
        throw_if(
            is_null($request->authenticatedUser()->defaultGroup),
            UserException::hasNoDefaultGroup($request->authenticatedUser())
        );

        $view = $request->enum('view', CollectionListView::class) ?: CollectionListView::AllGroups;

        return CollectionRowData::collection(
            $request
                ->authenticatedUser()
                ->defaultGroup
                ->collections()
                ->when(
                    $view->isAllGroups(),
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
                        ->orWhereRaw('LOWER(name) LIKE ?', '%'.strtolower($request->input('filter', '')).'%')
                    )
                )
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                )
        );
    }
}
