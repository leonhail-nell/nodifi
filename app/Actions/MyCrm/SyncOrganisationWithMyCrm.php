<?php

declare(strict_types=1);

namespace App\Actions\MyCrm;

use App\MyCRM\Concerns\InteractsWithMyCrm;
use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\MyCRM\Data\Contacts\Entities\UpdateEntityData;
use App\MyCRM\MyCrm;

/**
 * Thin wrapper for MyCRM entity API operations.
 *
 * This action encapsulates all MyCRM API calls for organisation syncing.
 * It accepts raw adviser IDs (MyCRM user IDs) and delegates to MyCRM resources.
 *
 * All operations are no-ops when `services.mycrm.sync_enabled` is false,
 * which is the default for local, dev, staging, and review environments.
 */
final readonly class SyncOrganisationWithMyCrm
{
    use InteractsWithMyCrm;

    public function __construct(private MyCrm $mycrm) {}

    /**
     * Create an entity in MyCRM and return the MyCRM entity ID.
     *
     * Returns null when sync is disabled.
     */
    public function createEntity(int $adviserId, CreateEntityData $data): ?int
    {
        if (! $this->shouldSync()) {
            return null;
        }

        return $this->mycrm
            ->onBehalfOfUser($adviserId)
            ->entities()
            ->create($data)
            ->id;
    }

    /**
     * Update an existing entity in MyCRM.
     */
    public function updateEntity(int $mycrmId, int $adviserId, UpdateEntityData $data): void
    {
        if (! $this->shouldSync()) {
            return;
        }

        $this->mycrm
            ->onBehalfOfUser($adviserId)
            ->entities()
            ->update($mycrmId, $data);
    }
}
