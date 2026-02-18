<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Actions\DetachMarketingTags;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;

final readonly class DetachMarketingTagController
{
    public function __invoke(
        Individual $individual,
        MarketingTag $marketingTag,
        DetachMarketingTags $detachMarketingTag,
    ) {
        $detachMarketingTag->__invoke($individual, collect([$marketingTag]));

        return response()->noContent();
    }
}
