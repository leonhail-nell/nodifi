<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Data\Responses\ApplicationRowData;
use App\Crm\Individuals\Concerns\FiltersApplicationInfo;
use App\Crm\Organisations\Http\Requests\GetOrganisationApplicationsRequest;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Database\Eloquent\Builder;
use RuntimeException;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetIntroducerApplicationsController
{
    use FiltersApplicationInfo;

    public function __invoke(
        Organisation $organisation,
        GetOrganisationApplicationsRequest $request,
    ) {
        throw_if(
            is_null($organisation->introducerGroup),
            new RuntimeException('Organisation does not have an introducer group.'),
        );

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
                ->when(
                    $organisation->introducerGroup,
                    fn (Builder $query, $introducerGroup) => $query->whereHas('referredBy', fn (Builder $q) => $q->where('default_group_id', $introducerGroup->id))
                )
                ->where(function (Builder $query) {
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
                            'productType' => 'loans.product_type',
                            default => 'applications.updated_at',
                        };

                        $query->orderBy($sortField, $request->sortOrder());
                    },
                    fn (Builder $query) => $query->orderByDesc('applications.updated_at')
                )
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                ),
            PaginatedDataCollection::class
        );
    }
}
