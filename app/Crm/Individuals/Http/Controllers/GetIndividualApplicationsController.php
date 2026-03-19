<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\ApplicationRowData;
use App\Crm\Individuals\Http\Requests\GetIndividualApplicationsRequest;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetIndividualApplicationsController
{
    public function __invoke(
        Individual $individual,
        GetIndividualApplicationsRequest $request,
    ) {
        $group = $request->authenticatedUser()->defaultGroupOrFail();

        $query = $group->applications()
            ->with([
                'owner',
                'loan',
            ])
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
                function (Builder $query) use ($request) {
                    $normalizedFilter = Str::of($request->input('filter') ?: '')
                        ->trim()
                        ->lower();

                    return $query->where(fn ($query) => $query
                        ->orWhereRaw('LOWER(enquiry_reference) LIKE ?', '%'.$normalizedFilter.'%')
                        ->orWhereRaw('LOWER(description) LIKE ?', '%'.$normalizedFilter.'%')
                    );
                }
            )
            ->when(
                $request->has('sort'),
                fn (Builder $query) => $query->orderBy($request->sortField(), $request->sortOrder()),
                fn (Builder $query) => $query->orderByDesc('updated_at')
            );

        return ApplicationRowData::collect(
            $query->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            ),
            PaginatedDataCollection::class
        );
    }
}
