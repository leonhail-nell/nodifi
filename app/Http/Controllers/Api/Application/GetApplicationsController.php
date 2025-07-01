<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\GetApplications;
use App\Data\Applications\ApplicationRowData;
use App\Enums\Applications\ListProduct;
use App\Enums\Applications\ListStatus;
use App\Http\Requests\Api\Applications\GetApplicationsRequest;

final readonly class GetApplicationsController
{
    public function __invoke(
        GetApplicationsRequest $request,
        GetApplications $getApplications,
    ) {
        return ApplicationRowData::collection($getApplications->__invoke(
            user: $request->authenticatedUser(),
            page: $request->page(),
            perPage: $request->rowsPerPage(),
            sortField: $request->sortField('created_at'),
            sortOrder: $request->sortOrder(),
            nameFilter: $request->input('nameFilter', ''),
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
            requiredLoanAmountMin: $request->float('requiredLoanAmountMin'),
            requiredLoanAmountMax: $request->float('requiredLoanAmountMax'),
            dateFrom: $request->date('dateFrom'),
            dateTo: $request->date('dateTo'),
            includeArchived: $request->collect('statuses')
                ->contains(ListStatus::Archived->value),
            filterCommercial: $request->collect('productTypes')
                ->contains(ListProduct::Commercial->value)
        ));
    }
}
