<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\ApplicationRowData;
use App\Crm\Individuals\Concerns\FiltersApplicationInfo;
use App\Crm\Individuals\Http\Requests\GetIntroducerApplicationsRequest;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Database\Eloquent\Builder;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetIntroducerApplicationsController
{
    use FiltersApplicationInfo;

    public function __invoke(
        GetIntroducerApplicationsRequest $request,
        Individual $individual,
        User $introducerUser,
    ) {
        return ApplicationRowData::collect(
            $request->authenticatedUser()
                ->defaultGroupOrFail()
                ->applications()
                ->with([
                    'owner',
                    'loan',
                    'loan.actualLender',
                ])
                ->tap(fn (Builder $query) => $this->applyWithLenderJoin($query))
                ->where('referred_by_id', $introducerUser->id)
                ->where(function ($query) {
                    $query->whereNull('status')
                        ->orWhere('status', '!=', (string) ApplicationStatus::closedWon());
                })
                ->when(
                    $request->filled('filter'),
                    fn (Builder $query) => $this->applySearchByTerm($query, $request->string('filter')->trim()->toString())
                )
                ->when(
                    $request->has('sort'),
                    function (Builder $query) use ($request) {
                        $sortField = match ($request->sortField()) {
                            'description' => 'applications.description',
                            'lender' => 'lenders.name',
                            'status' => 'applications.status',
                            default => 'applications.updated_at',
                        };

                        $query->orderBy($sortField, $request->sortOrder());
                    },
                    fn (Builder $query) => $query->orderByDesc('applications.updated_at')
                )->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                ),
            PaginatedDataCollection::class
        );
    }
}
