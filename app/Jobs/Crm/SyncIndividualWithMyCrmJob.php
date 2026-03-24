<?php

declare(strict_types=1);

namespace App\Jobs\Crm;

use App\Actions\MyCrm\SyncIndividualWithMyCrm;
use App\Models\Crm\Individual;
use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\MyCRM\Data\Contacts\People\UpdatePersonData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class SyncIndividualWithMyCrmJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public readonly Individual $individual)
    {
        $this->afterCommit();
    }

    public function handle(SyncIndividualWithMyCrm $service): void
    {
        if (blank($this->individual->owner?->mycrm_id)) {
            return;
        }

        if (blank($this->individual->mycrm_id)) {
            $mycrmId = rescue(
                fn () => $service->createPerson(
                    adviserId: (int) $this->individual->owner->mycrm_id,
                    data: CreatePersonData::fromIndividual($this->individual, $this->individual->marketing_consent),
                ),
            );

            if (filled($mycrmId)) {
                $this->individual->update(['mycrm_id' => $mycrmId]);
            }

            return;
        }

        rescue(
            fn () => $service->updatePerson(
                mycrmId: $this->individual->mycrm_id,
                adviserId: (int) $this->individual->owner->mycrm_id,
                data: UpdatePersonData::fromIndividual($this->individual),
            ),
        );
    }
}
