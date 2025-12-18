<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Data\Responses\ApplicableEntityData;
use App\Crm\Organisations\Http\Requests\GetApplicableIndividualsRequest;
use App\Models\Crm\Organisation;

class GetApplicableIndividualsController
{
    public function __invoke(
        Organisation $organisation,
        GetApplicableIndividualsRequest $request,
    ) {
        return ApplicableEntityData::collection($request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->individuals()
            ->notArchived()
            ->when(
                $request->input('firstName'),
                fn ($query) => $query->whereRaw('LOWER(first_name) LIKE ?', ['%'.strtolower($request->input('firstName')).'%'])
            )
            ->when(
                $request->input('lastName'),
                fn ($query) => $query->whereRaw('LOWER(last_name) LIKE ?', ['%'.strtolower($request->input('lastName')).'%'])
            )
            ->when(
                $request->input('phone'),
                fn ($query) => $query->whereRaw('LOWER(phone) LIKE ?', ['%'.strtolower($request->input('phone')).'%'])
            )
            ->when(
                $request->input('email'),
                fn ($query) => $query->whereRaw('LOWER(email) LIKE ?', ['%'.strtolower($request->input('email')).'%'])
            )
            ->orderBy('first_name')
            ->orderBy('middle_name')
            ->orderBy('last_name')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
