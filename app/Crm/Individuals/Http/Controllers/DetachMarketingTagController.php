<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;

final readonly class DetachMarketingTagController
{
    public function __invoke(
        Individual $individual,
        MarketingTag $marketingTag,
    ) {
        $individual->marketingTags()->detach($marketingTag->id);

        if ($marketingTag->individuals()->doesntExist()) {
            $marketingTag->delete();
        }

        return response()->noContent();
    }
}
