<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Http\Requests\Contracts\HasApplicationFilters;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class GetTotalSubmissions
{
    public function __invoke(Request&HasApplicationFilters $request, ApplicationStatus $status): int
    {
        $query = Application::query()
            ->submissions()
            ->where('status', $status)
            ->whereHas('owner', fn (Builder $query) => $query->active()->accessible($request->user()));

        if (filled($request->nameFilter())) {
            $query->whereNameLike($request->nameFilter());
        }

        if (filled($request->userFilter())) {
            $query->where('owner_user_id', $request->userFilter());
        }

        return $query->count();
    }
}
