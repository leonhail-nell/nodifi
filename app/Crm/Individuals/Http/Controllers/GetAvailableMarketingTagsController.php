<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\MarketingTagData;
use App\Crm\Individuals\Http\Requests\GetAvailableMarketingTagsRequest;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;

final readonly class GetAvailableMarketingTagsController
{
    public function __invoke(GetAvailableMarketingTagsRequest $request, Individual $individual)
    {
        return MarketingTag::query()
            ->where('owning_broker_group_id', $request->authenticatedUser()->defaultGroupOrFail()->id)
            ->whereIntegerNotInRaw('id', $individual->marketingTags()->pluck('id'))
            ->when(
                $request->filled('search'),
                fn ($query) => $query->where('name', 'LIKE', '%'.$request->string('search').'%')
            )
            ->orderBy('name')
            ->limit(15)
            ->get()
            ->map(MarketingTagData::fromMarketingTag(...));
    }
}
