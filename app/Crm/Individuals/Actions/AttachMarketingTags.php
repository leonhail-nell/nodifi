<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Actions;

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use Illuminate\Support\Collection;

final readonly class AttachMarketingTags
{
    /**
     * Attach marketing tags to an individual.
     *
     * @param  array<int, string>  $tagNames
     * @return \Illuminate\Support\Collection<int, \App\Models\Crm\MarketingTag>
     */
    public function __invoke(
        Individual $individual,
        Group $group,
        array $tagNames,
        bool $replace = false,
    ): Collection {
        $tags = collect($tagNames)
            ->unique()
            ->map(fn (string $name) => MarketingTag::firstOrCreate([
                'owning_broker_group_id' => $group->id,
                'name' => $name,
            ]));

        $individual->marketingTags()->sync(
            $tags->pluck('id')->toArray(),
            detaching: $replace
        );

        return $tags;
    }
}
