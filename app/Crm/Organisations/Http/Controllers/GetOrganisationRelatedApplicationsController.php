<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Data\Responses\RelatedApplicationRowData;
use App\Crm\Deals\Enum\DealRole;
use App\Crm\Enums\EntityType as CrmEnumsEntityType;
use App\Crm\Individuals\Concerns\FiltersApplicationInfo;
use App\Crm\Organisations\Http\Requests\GetOrganisationApplicationsRequest;
use App\Models\Application\Application;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetOrganisationRelatedApplicationsController
{
    use FiltersApplicationInfo;

    public function __invoke(
        Organisation $organisation,
        GetOrganisationApplicationsRequest $request,
    ) {
        $relatedKindIds = collect([
            Kinds\Part::trustee(),
            Kinds\Part::guarantor(),
            Kinds\Part::accountant(),
            Kinds\Part::referenceAccountant(),
            Kinds\Part::beneficialOwner(),
            Kinds\Part::partner(),
            Kinds\Part::solicitor(),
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
                    'businesses' => fn ($q) => $q->where('organisation_id', $organisation->id)->with('parentParts.kind'),
                    'relatedContacts' => fn ($q) => $q->where('organisation_id', $organisation->id),
                ])
                ->where(function (Builder $query) use ($organisation, $relatedKindIds) {
                    $query->whereHas('businesses', function (Builder $query) use ($organisation, $relatedKindIds) {
                        $query->where('organisation_id', $organisation->id)
                            ->whereHas('parentParts', function (Builder $query) use ($relatedKindIds) {
                                $query->whereIn('kind_id', $relatedKindIds);
                            });
                    });
                    $query->orWhereHas('relatedContacts', function (Builder $query) use ($organisation) {
                        $query->where('organisation_id', $organisation->id)
                            ->whereJsonLength('roles', '>', 0);
                    });
                })
                ->when(
                    $request->filled('filter'),
                    function (Builder $query) use ($request, $organisation) {
                        $normalizedFilter = (string) $request->string('filter')->trim()->lower();
                        $filter = "%{$normalizedFilter}%";

                        return $query->where(function (Builder $query) use ($filter, $normalizedFilter, $organisation, $request) {
                            $this->applySearchByTerm($query, $request->string('filter')->trim()->toString());

                            $query->orWhereHas('people', fn (Builder $q) => $q
                                ->where('individual_id', $organisation->id)
                                ->whereHas('parentParts', fn (Builder $q) => $q
                                    ->whereHas('kind', fn (Builder $q) => $q
                                        ->whereRaw('LOWER(name) LIKE ?', [$filter])
                                    )
                                )
                            )
                                ->orWhereHas('relatedContacts', function (Builder $q) use ($normalizedFilter, $organisation) {
                                    $q->where('organisation_id', $organisation->id)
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
                            'description' => 'applications.description',
                            'lender' => 'lenders.name',
                            'status' => 'applications.status',
                            'applicant' => 'applications.name',
                            default => 'applications.updated_at',
                        };

                        $query->orderBy($sortField, $request->sortOrder());
                    },
                    fn (Builder $query) => $query->orderByDesc('applications.updated_at')
                )
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page(),
                )
                ->through(fn (Application $application) => RelatedApplicationRowData::fromApplication($application, CrmEnumsEntityType::Organisation)),
            PaginatedDataCollection::class
        );
    }
}
