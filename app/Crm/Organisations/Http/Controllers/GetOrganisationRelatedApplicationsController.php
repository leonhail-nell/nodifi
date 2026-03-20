<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Data\Responses\RelatedApplicationRowData;
use App\Crm\Organisations\Http\Requests\GetOrganisationApplicationsRequest;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetOrganisationRelatedApplicationsController
{
    public function __invoke(
        Organisation $organisation,
        GetOrganisationApplicationsRequest $request,
    ) {
        $businessesOnApplications = $organisation->businessesOnRelatedApplications()
            ->map(RelatedApplicationRowData::fromBusiness(...));

        $relatedContactsOnApplications = $organisation
            ->relatedContacts
            ->filter(fn (RelatedContact $contact) => $contact->roles->isNotEmpty())
            ->map(RelatedApplicationRowData::fromRelatedContact(...));

        $relatedApplications = collect($businessesOnApplications
            ->concat($relatedContactsOnApplications)
            ->groupBy('id')
            ->map(fn (Collection $group) => RelatedApplicationRowData::from([
                ...$group->first()?->toArray() ?? [],
                'roles' => $group->flatMap->roles->unique()->values()->all(),
                'lastUpdated' => $group->max('lastUpdated'),
            ]))->values()->all());

        $filteredApplications = $relatedApplications
            ->when(
                $request->filled('filter'),
                function (Collection $collection) use ($request) {
                    $normalizedFilter = (string) Str::of($request->input('filter') ?: '')
                        ->trim()
                        ->lower();

                    return $collection->filter(function (RelatedApplicationRowData $app) use ($normalizedFilter) {
                        return Str::contains(strtolower((string) $app->enquiryReference), $normalizedFilter)
                            || Str::contains(strtolower((string) $app->description), $normalizedFilter);
                    });
                }
            )
            ->when(
                $request->has('sort'),
                function (Collection $collection) use ($request) {
                    $sortField = $request->sortField() === 'updated_at'
                        ? 'lastUpdated'
                        : Str::camel($request->sortField());

                    return $request->sortOrder() === 'desc'
                        ? $collection->sortByDesc($sortField)
                        : $collection->sortBy($sortField);
                },
                function (Collection $collection) {
                    return $collection->sortByDesc('lastUpdated');
                }
            );

        $page = $request->page();
        $perPage = $request->rowsPerPage();

        $paginator = new LengthAwarePaginator(
            items: $filteredApplications->forPage($page, $perPage)->values(),
            total: $filteredApplications->count(),
            perPage: $perPage,
            currentPage: $page,
            options: ['path' => $request->url(), 'query' => $request->query()]
        );

        return RelatedApplicationRowData::collect(
            $paginator,
            PaginatedDataCollection::class
        );
    }
}
