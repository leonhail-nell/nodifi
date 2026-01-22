<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\MarketingTagData;
use App\Crm\Individuals\Http\Requests\AttachMarketingTagRequest;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;

final readonly class AttachMarketingTagController
{
    public function __invoke(
        AttachMarketingTagRequest $request,
        Individual $individual,
    ) {
        $groupId = $request->authenticatedUser()
            ->defaultGroupOrFail()
            ->id;

        $tag = MarketingTag::firstOrCreate(array_filter([
            'id' => $request->input('id'),
            'owning_broker_group_id' => $groupId,
            'name' => $request->validated('name'),
        ]));

        $individual->marketingTags()->syncWithoutDetaching($tag);

        return response()->json(MarketingTagData::fromMarketingTag($tag));
    }
}
