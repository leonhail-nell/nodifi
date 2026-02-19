<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Actions;

use App\Actions\MyCrm\SyncIndividualWithMyCrm;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use Illuminate\Support\Collection;

final readonly class AttachMarketingTags
{
    public function __construct(private SyncIndividualWithMyCrm $syncIndividualWithMyCrm) {}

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
            ->filter()
            ->unique()
            ->map(fn (string $name) => MarketingTag::firstOrCreate([
                'owning_broker_group_id' => $group->id,
                'name' => $name,
            ]));

        $individual->marketingTags()->sync(
            $tags->pluck('id')->toArray(),
            detaching: $replace
        );

        $this->syncSegmentationToMyCrm($individual);

        return $tags;
    }

    /**
     * Sync marketing tags as segmentation memberships to MyCRM.
     *
     * Only syncs if individual has mycrm_id, owner has mycrm_id, and there are tags to sync
     */
    private function syncSegmentationToMyCrm(Individual $individual): void
    {
        // Early return if individual or owner lacks MyCRM ID
        if (blank($individual->mycrm_id)) {
            return;
        }

        $individual->loadMissing('owner');

        if (blank($individual->owner) || blank($individual->owner->mycrm_id)) {
            return;
        }

        $this->syncIndividualWithMyCrm->updateSegmentationMemberships(
            mycrmId: (int) $individual->mycrm_id,
            adviserId: (int) $individual->owner->mycrm_id,
            segmentationIds: $individual->marketingTags()->pluck('name')->toArray(),
        );
    }
}
