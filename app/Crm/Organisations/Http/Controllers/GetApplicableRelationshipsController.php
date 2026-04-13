<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Enums\EntityType;
use App\Crm\Http\Requests\GetApplicableRelationshipsRequest;
use App\Crm\Organisations\Data\Responses\ApplicableRelationshipData;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Illuminate\Support\Facades\DB;
use Spatie\LaravelData\PaginatedDataCollection;

class GetApplicableRelationshipsController
{
    public function __invoke(
        Organisation $organisation,
        GetApplicableRelationshipsRequest $request,
    ) {
        $organisationQuery = Organisation::query()
            ->where('owning_broker_group_id', $request->authenticatedUser()->defaultGroup?->id)
            ->notArchived()
            ->whereNot('id', $organisation->id)
            ->when(
                $request->has('filter'),
                fn ($builder) => $builder->defaultFilter($request->input('filter'))
            )
            ->selectRaw('id, ? as entity_type, COALESCE(legal_name, business_name) as name', [Organisation::class]);

        $individualQuery = Individual::query()
            ->where('owning_broker_group_id', $request->authenticatedUser()->defaultGroup?->id)
            ->notArchived()
            ->when(
                $request->has('filter'),
                fn ($builder) => $builder->defaultFilter($request->input('filter'))
            )
            ->selectRaw('id, ? as entity_type, CONCAT(first_name, " ", last_name) as name', [Individual::class]);

        $paginated = DB::table($organisationQuery->union($individualQuery)->toBase(), 'subquery')
            ->when(
                $request->has('entityType'),
                fn ($builder) => $builder->where('entity_type', $request->enum('entityType', EntityType::class)?->toClass())
            )
            ->orderBy('name')
            ->paginate(
                perPage: $request->rowsPerPage(),
                columns: ['id', 'entity_type'],
                page: $request->page(),
            )
            ->through(fn ($item) => $item->entity_type::find($item->id));

        return ApplicableRelationshipData::collect($paginated, PaginatedDataCollection::class);
    }
}
