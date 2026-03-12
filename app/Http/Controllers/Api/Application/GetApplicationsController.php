<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\GetApplications;
use App\Crm\Deals\Enum\DealListView;
use App\Data\Applications\ApplicationRowData;
use App\Enums\Applications\ListProduct;
use App\Enums\Applications\ListStatus;
use App\Http\Requests\Api\Applications\GetApplicationsRequest;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetApplicationsController
{
    public function __invoke(
        GetApplicationsRequest $request,
        GetApplications $getApplications,
    ) {
        $user = $request->authenticatedUser();

        $view = $request->enum('view', DealListView::class);

        if ($view === DealListView::RecentlyViewed && ! ($user->defaultGroup->can_access_new_crm ?? false)) {
            $view = null;
        }

        return ApplicationRowData::collect($getApplications->__invoke(
            user: $user,
            page: $request->page(),
            perPage: $request->rowsPerPage(),
            sortField: $request->has('sort') ? $request->sortField() : null,
            sortOrder: $request->has('sort') ? $request->sortOrder() : null,
            nameFilter: $request->input('filter', ''),
            productTypes: $request->collect('product')
                ->map(fn ($product) => ListProduct::from($product)->toProductType())
                ->filter()
                ->all(),
            ownerUsers: $request->array('ownerUserFilter'),
            statuses: $request->collect('statuses')
                ->map(fn ($status) => ListStatus::from($status)->toApplicationStatus())
                ->filter()
                ->all(),
            lenders: $request->array('lenders'),
            dateFrom: $request->date('dateFrom'),
            dateTo: $request->date('dateTo'),
            filterCommercial: $request->collect('product')
                ->contains(ListProduct::Commercial->value),
            view: $view,
        ), PaginatedDataCollection::class);
    }
}
