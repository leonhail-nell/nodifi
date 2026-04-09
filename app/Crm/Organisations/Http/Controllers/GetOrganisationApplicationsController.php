<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Data\Responses\ApplicationRowData;
use App\Crm\Individuals\Concerns\FiltersApplicationInfo;
use App\Crm\Organisations\Http\Requests\GetOrganisationApplicationsRequest;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Database\Eloquent\Builder;

use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetOrganisationApplicationsController
{
    use FiltersApplicationInfo;

    public function __invoke(
        Organisation $organisation,
        GetOrganisationApplicationsRequest $request,
    ) {
        return ApplicationRowData::collect(
            $request->authenticatedUser()
                ->defaultGroupOrFail()
                ->applications()
                ->tap(fn (Builder $query) => $this->applyWithLenderJoin($query))
                ->with([
                    'owner',
                    'loan',
                    'loan.actualLender',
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
                ->when($request->filled('filter'), function (Builder $query) use ($request) {
                    $this->applySearchByTerm($query, $request->string('filter')->trim()->toString());
                })
                ->when($request->has('sort'), function (Builder $query) use ($request) {
                    $sortField = match ($request->sortField()) {
                        'description' => 'applications.description',
                        'lender' => 'lenders.name',
                        'status' => 'applications.status',
                        'productType' => 'loans.product_type',
                        default => 'applications.updated_at',
                    };

                    $query->orderBy($sortField, $request->sortOrder());
                }, fn (Builder $query) => $query->orderByDesc('applications.updated_at'))
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                ),
            PaginatedDataCollection::class
        );
    }
}
