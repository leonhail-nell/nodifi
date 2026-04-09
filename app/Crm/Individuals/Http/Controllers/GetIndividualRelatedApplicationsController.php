<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\RelatedApplicationRowData;
use App\Crm\Deals\Enum\DealRole;
use App\Crm\Enums\EntityType as CrmEnumsEntityType;
use App\Crm\Individuals\Concerns\FiltersApplicationInfo;
use App\Crm\Individuals\Http\Requests\GetIndividualApplicationsRequest;
use App\Models\Application\Application;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetIndividualRelatedApplicationsController
{
    use FiltersApplicationInfo;

    public function __invoke(
        GetIndividualApplicationsRequest $request,
        Individual $individual,
    ) {
        $relatedKindIds = collect([
            Kinds\Part::trustee(),
            Kinds\Part::guarantor(),
            Kinds\Part::referenceAccountant(),
            Kinds\Part::director(),
            Kinds\Part::beneficialOwner(),
            Kinds\Part::partner(),
            Kinds\Part::nonBorrowingSpouse(),
        ])->map(fn (Kinds\Part $kind) => (string) $kind)->all();

        return RelatedApplicationRowData::collect(
            $request->authenticatedUser()
                ->defaultGroupOrFail()
                ->applications()
                ->select('applications.*')
                ->tap(fn (Builder $query) => $this->applyWithLenderJoin($query))
                ->with([
                    'owner',
                    'loan',
                    'loan.actualLender',
                    'people' => fn ($q) => $q->where('individual_id', $individual->id)
                        ->with(['parentParts.kind']),
                    'relatedContacts' => fn ($q) => $q->where('individual_id', $individual->id),
                ])
                ->where(function (Builder $query) use ($individual, $relatedKindIds) {
                    $query->whereHas('people', function (Builder $query) use ($individual, $relatedKindIds) {
                        $query->where('individual_id', $individual->id)
                            ->whereHas('parentParts', function (Builder $query) use ($relatedKindIds) {
                                $query->whereIn('kind_id', $relatedKindIds);
                            });
                    });

                    $query->orWhereHas('relatedContacts', function (Builder $query) use ($individual) {
                        $query->where('individual_id', $individual->id)
                            ->whereJsonLength('roles', '>', 0);
                    });
                })
                ->when(
                    $request->filled('filter'),
                    function (Builder $query) use ($request, $individual) {
                        $normalizedFilter = (string) $request->string('filter')->trim()->lower();
                        $filter = "%{$normalizedFilter}%";

                        return $query->where(function (Builder $query) use ($filter, $normalizedFilter, $individual, $request) {
                            $this->applySearchByTerm($query, $request->string('filter')->trim()->toString());

                            $query->orWhereHas('people', fn (Builder $q) => $q
                                ->where('individual_id', $individual->id)
                                ->whereHas('parentParts', fn (Builder $q) => $q
                                    ->whereHas('kind', fn (Builder $q) => $q
                                        ->whereRaw('LOWER(name) LIKE ?', [$filter])
                                    )
                                )
                            )
                                ->orWhereHas('relatedContacts', function (Builder $q) use ($normalizedFilter, $individual) {
                                    $q->where('individual_id', $individual->id)
                                        ->where(function (Builder $sub) use ($normalizedFilter) {
                                            collect(DealRole::cases())
                                                ->filter(fn (DealRole $role) => Str::contains($role->value, $normalizedFilter, true))
                                                ->each(fn (DealRole $role) => $sub->orWhereJsonContains('roles', $role->value))
                                                ->whenEmpty(fn () => $sub->whereRaw('1 = 0'));
                                        });
                                });
                        });
                    }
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
                )
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                )->through(fn (Application $application) => RelatedApplicationRowData::fromApplication($application, CrmEnumsEntityType::Individual)),
            PaginatedDataCollection::class
        );
    }
}
