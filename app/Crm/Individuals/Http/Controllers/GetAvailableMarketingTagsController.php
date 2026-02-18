<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\MarketingTagData;
use App\Crm\Individuals\Http\Requests\GetAvailableMarketingTagsRequest;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;

final readonly class GetAvailableMarketingTagsController
{
    public function __invoke(
        GetAvailableMarketingTagsRequest $request,
        ?Individual $individual = null,
    ) {
        return MarketingTag::query()
            ->where('owning_broker_group_id', $request->authenticatedUser()->defaultGroupOrFail()->id)
            ->when(filled($individual),
                fn ($query) => $query->whereIntegerNotInRaw('id', $individual?->marketingTags()->select('id')->get() ?: [])
            )
            ->when(filled($request->input('search')),
                fn ($query) => $query->where('name', 'LIKE', '%'.$request->input('search').'%')
            )
            ->orderBy('name')
            ->limit(15)
            ->get()
            ->map(MarketingTagData::fromMarketingTag(...));
    }
}
