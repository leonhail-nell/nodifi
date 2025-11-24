<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Enum\TaggedRole;
use App\Crm\Organisations\Data\Responses\OrganisationRowData;
use App\Crm\Organisations\Http\Requests\GetOrganisationsRequest;
use App\Nodifi\Enum\Kinds;
use RuntimeException;

class GetOrganisationsController
{
    public function __invoke(GetOrganisationsRequest $request)
    {
        throw_if(
            is_null($request->authenticatedUser()->defaultGroup),
            new RuntimeException()
        );

        return OrganisationRowData::collection($request
            ->authenticatedUser()
            ->defaultGroup
            ->organisations()
            ->when(
                ! $request->boolean('showArchived'),
                fn ($query) => $query->whereNull('archived_at')
            )
            ->when(
                $request->date('createdFrom'),
                fn ($query) => $query->where('created_at', '>=', $request->date('createdFrom'))
            )
            ->when(
                $request->date('createdTo'),
                fn ($query) => $query->where('created_at', '<=', $request->date('createdTo'))
            )
            ->when(
                $request->array('entityType'),
                fn ($query) => $query->whereIn('kind_id', $request->array('entityType'))
            )
            ->when(
                $request->collect('role')->has(TaggedRole::Client->value),
                fn ($query) => $query->whereHas('businesses', fn ($query) => $query
                    ->whereHas('parentParts', fn ($query) => $query
                        ->where('kind_id', Kinds\Part::applicant())
                    )
                )
            )
            ->when(
                $request->has('filter'),
                fn ($query) => $query->where(fn ($query) => $query
                    ->whereRaw('LOWER(legal_name) LIKE ?', ['%'.strtolower($request->input('filter') ?: '').'%'])
                    ->orWhere(fn ($query) => $query
                        ->whereNull('legal_name')
                        ->whereRaw('LOWER(business_name) LIKE ?', ['%'.strtolower($request->input('filter') ?: '').'%'])
                    )
                )
            )

            // TODO: Add filtering by "Primary Contact" once the part tree
            // is in place.

            // TODO: Add filtering by "Supplier" once the contacts
            // relationship is in place.

            // TODO: Add filtering by "Introducer" once the introducer
            // relationship is in place.

            ->orderByRaw('COALESCE(legal_name, business_name) ASC')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
