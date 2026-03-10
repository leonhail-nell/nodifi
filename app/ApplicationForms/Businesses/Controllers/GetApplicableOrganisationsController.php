<?php

declare(strict_types=1);

namespace App\ApplicationForms\Businesses\Controllers;

use App\ApplicationForms\Businesses\Requests\GetApplicableOrganisationsRequest;
use App\Data\ApplicableEntityData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Illuminate\Auth\Access\AuthorizationException;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetApplicableOrganisationsController
{
    public function __invoke(
        GetApplicableOrganisationsRequest $request,
        Application $application,
        Business $business,
    ) {
        throw_unless(
            condition: $request->authenticatedUser()->isNodifiUser() && ($request->authenticatedUser()->defaultGroup?->can_access_new_crm ?: false),
            exception: new AuthorizationException('You do not have access to the NewCRM.'),
        );

        return ApplicableEntityData::collect($application
            ->groupOrFail()
            ->organisations()
            ->notArchived()
            ->when(
                $request->input('entityName'),
                fn ($query) => $query->defaultFilter($request->input('entityName'))
            )
            ->when(
                $request->input('entityType'),
                fn ($query) => $query->where('kind_id', $request->input('entityType'))
            )
            ->when(
                $request->input('abn'),
                fn ($query) => $query->whereRaw('LOWER(abn) LIKE ?', [$request->input('abn').'%'])
            )
            ->when(
                $request->input('acn'),
                fn ($query) => $query->whereRaw('LOWER(acn) LIKE ?', [$request->input('acn').'%'])
            )
            ->when(
                $request->input('trustType'),
                fn ($query) => $query->where('trust_type', $request->input('trustType'))
            )
            ->orderByRaw('COALESCE(legal_name, business_name) ASC')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            ),
            PaginatedDataCollection::class
        );
    }
}
