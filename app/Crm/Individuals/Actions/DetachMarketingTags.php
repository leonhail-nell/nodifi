<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Actions;

use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use Illuminate\Support\Collection;

final readonly class DetachMarketingTags
{
    /**
     * @param  \Illuminate\Support\Collection<\App\Models\Crm\MarketingTag>  $tags
     */
    public function __invoke(
        Individual $individual,
        Collection $tags,
    ): void {
        // Remove from the individual
        $individual->marketingTags()->detach($tags);

        // Clean up unused tags
        $tags
            ->each(fn (MarketingTag $tag) => $tag->individuals()->doesntExist()
                ? $tag->delete()
                : null
            );
    }
}
