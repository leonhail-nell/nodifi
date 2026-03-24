<?php

declare(strict_types=1);

namespace App\Jobs\Crm;

use App\Actions\MyCrm\SyncOrganisationWithMyCrm;
use App\Models\Crm\Organisation;
use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\MyCRM\Data\Contacts\Entities\UpdateEntityData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class SyncOrganisationWithMyCrmJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public readonly Organisation $organisation)
    {
        $this->afterCommit();
    }

    public function handle(SyncOrganisationWithMyCrm $service): void
    {
        if (blank($this->organisation->owner?->mycrm_id)) {
            return;
        }

        if (blank($this->organisation->mycrm_id)) {
            $mycrmId = rescue(
                fn () => $service->createEntity(
                    adviserId: (int) $this->organisation->owner->mycrm_id,
                    data: CreateEntityData::fromOrganisation($this->organisation),
                ),
            );

            if (filled($mycrmId)) {
                $this->organisation->update(['mycrm_id' => $mycrmId]);
            }

            return;
        }

        rescue(
            fn () => $service->updateEntity(
                mycrmId: $this->organisation->mycrm_id,
                adviserId: (int) $this->organisation->owner->mycrm_id,
                data: UpdateEntityData::fromOrganisation($this->organisation),
            ),
        );
    }
}
