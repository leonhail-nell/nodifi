<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\ApplicationRowData;
use App\Crm\Individuals\Concerns\FiltersApplicationInfo;
use App\Crm\Individuals\Http\Requests\GetIndividualApplicationsRequest;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Database\Eloquent\Builder;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetIndividualApplicationsController
{
    use FiltersApplicationInfo;

    public function __invoke(
        GetIndividualApplicationsRequest $request,
        Individual $individual,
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
                ->whereHas('people', function ($query) use ($individual) {
                    $query->where('individual_id', $individual->id)
                        ->whereHas('parentParts', function ($query) {
                            $query->where('kind_id', (string) Kinds\Part::applicant());
                        });
                })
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
                            'applicant' => 'applications.name',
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
