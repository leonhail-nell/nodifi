<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\CustomerApplicationData;
use App\Http\Requests\Api\Applications\GetApplicationsRequest;
use Illuminate\Contracts\Database\Query\Builder;

final readonly class GetCustomerApplicationsController
{
    public function __invoke(
        GetApplicationsRequest $request,
    ) {
        return CustomerApplicationData::collection(
            $request->authenticatedUser()
                ->applications()
                ->whereNot(
                    fn (Builder $q) => $q->commercialLending()
                )
                ->latest()
                ->get()
        );
    }
}
