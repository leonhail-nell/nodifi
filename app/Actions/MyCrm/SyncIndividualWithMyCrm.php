<?php

declare(strict_types=1);

namespace App\Actions\MyCrm;

use App\MyCRM\Concerns\InteractsWithMyCrm;
use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\MyCRM\Data\Contacts\People\UpdatePersonData;
use App\MyCRM\MyCrm;

/**
 * Thin wrapper for MyCRM person API operations.
 *
 * This action encapsulates all MyCRM API calls for individual syncing.
 * It accepts raw adviser IDs (MyCRM user IDs) and delegates to MyCRM resources.
 *
 * All operations are no-ops when `services.mycrm.sync_enabled` is false,
 * which is the default for local, dev, staging, and review environments.
 */
final readonly class SyncIndividualWithMyCrm
{
    use InteractsWithMyCrm;

    public function __construct(private MyCrm $mycrm) {}

    /**
     * Create a person in MyCRM and return the MyCRM person ID.
     *
     * Returns null when sync is disabled.
     */
    public function createPerson(int $adviserId, CreatePersonData $data): ?int
    {
        if (! $this->shouldSync()) {
            return null;
        }

        return $this->mycrm
            ->onBehalfOfUser($adviserId)
            ->people()
            ->create($data)
            ->id;
    }

    /**
     * Update an existing person in MyCRM.
     */
    public function updatePerson(int $mycrmId, int $adviserId, UpdatePersonData $data): void
    {
        if (! $this->shouldSync()) {
            return;
        }

        $this->mycrm
            ->onBehalfOfUser($adviserId)
            ->people()
            ->update($mycrmId, $data);
    }

    /**
     * Update segmentation memberships for a person in MyCRM.
     *
     * @param  string[]  $segmentationIds
     */
    public function updateSegmentationMemberships(int $mycrmId, int $adviserId, array $segmentationIds): void
    {
        if (! $this->shouldSync()) {
            return;
        }

        $this->mycrm
            ->onBehalfOfUser($adviserId)
            ->people()
            ->segmentation($mycrmId, $segmentationIds);
    }
}
