<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Data\Responses\ApplicationRowData;
use App\Crm\Organisations\Http\Requests\GetOrganisationApplicationsRequest;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Database\Eloquent\Builder;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetOrganisationApplicationsController
{
    public function __invoke(
        Organisation $organisation,
        GetOrganisationApplicationsRequest $request,
    ) {
        $group = $request->authenticatedUser()->defaultGroupOrFail();

        $query = $group->applications()
            ->with([
                'owner',
                'loan',
            ])
            ->whereHas('businesses', function ($query) use ($organisation) {
                $query->where('organisation_id', $organisation->id)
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
                    $normalizedFilter = $request->string('filter')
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
