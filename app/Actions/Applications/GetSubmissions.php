<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Data\Applications\ApplicationListData;
use App\Http\Requests\Contracts\HasApplicationFilters;
use App\Http\Requests\Contracts\HasSorting;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class GetSubmissions
{
    /**
     * @return \Illuminate\Support\Collection<array-key, \App\Data\Applications\ApplicationListData>
     */
    public function __invoke(Request&HasSorting&HasApplicationFilters $request, ApplicationStatus $status, int $limit): Collection
    {
        $query = Application::with([
            'owner',
            'lenderSubmissions.lender',
            'assisterSubmissions.assister',
            'people',
            'businesses',
            'leads',
            'loan',
        ])
            ->submissions()
            ->where('status', $status)
            ->whereHas('owner', fn ($query) => $query->active()->accessible($request->user()))
            ->orderBy('created_at', 'desc')
            ->limit($limit);

        if (filled($request->nameFilter())) {
            $query->whereNameLike($request->nameFilter());
        }

        if (filled($request->userFilter())) {
            $query->where('owner_user_id', $request->userFilter());
        }

        return ApplicationListData::collection($query->get())
            ->toCollection();
    }
}
