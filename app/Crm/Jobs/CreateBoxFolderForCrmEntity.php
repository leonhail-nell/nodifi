<?php

declare(strict_types=1);

namespace App\Crm\Jobs;

use App\Box\Box;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Illuminate\Bus\Queueable;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class CreateBoxFolderForCrmEntity implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        private readonly Individual|Organisation $entity,
    ) {}

    public function handle(Box $box, #[Config('boxapi.folder_id')] int $initialParentFolderId): void
    {
        if (app()->isLocal()) {
            return;
        }

        if (filled($this->entity->box_folder_id)) {
            return;
        }

        $entityFolderName = match (true) {
            $this->entity instanceof Individual => 'individuals',
            $this->entity instanceof Organisation => 'organisations',
        };

        $path = vsprintf('app/%s/%s/%s', [
            $this->entity->owningBrokerGroup->id,
            $entityFolderName,
            $this->entity->id,
        ]);

        $newFolder = $box->createNestedFolder($path, $initialParentFolderId);

        $this->entity->update(['box_folder_id' => $newFolder->id]);
    }
}
