<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\MarketingTagData;
use App\Crm\Individuals\Actions\AttachMarketingTags;
use App\Crm\Individuals\Http\Requests\AttachMarketingTagRequest;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;

final readonly class AttachMarketingTagController
{
    public function __construct(
        private AttachMarketingTags $attachMarketingTags,
    ) {}

    public function __invoke(
        AttachMarketingTagRequest $request,
        Individual $individual,
    ) {
        $group = $request->authenticatedUser()->defaultGroupOrFail();

        // Resolve tag name from either id or name parameter
        $tagName = $request->filled('id')
            ? MarketingTag::where('id', $request->input('id'))->value('name')
            : $request->validated('name');

        // Attach tags using the action (additive behavior)
        $tags = $this->attachMarketingTags->__invoke(
            individual: $individual,
            group: $group,
            tagNames: [$tagName],
            replace: false
        );

        /** @var \App\Models\Crm\MarketingTag $firstTag */
        $firstTag = $tags->first();

        return response()->json(MarketingTagData::fromMarketingTag($firstTag));
    }
}
