<?php

namespace App\Box\Jobs;

use App\Box\Box;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\Attributes\WithoutRelations;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;

class CreateFoldersForApplication implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    protected int $parentFolderId;

    public function __construct(
        #[WithoutRelations] protected Application $application,
        ?int $parentFolderId = null,
    ) {
        $this->parentFolderId = $parentFolderId ?? (int) config('boxapi.folder_id');
    }

    public function handle(Box $box)
    {
        if (app()->isLocal()) {
            return;
        }

        if (filled($this->application->box?->folder) || filled($this->application->box?->b2c_folder)) {
            return;
        }

        $b2bFolder = $box->createNestedFolder(vsprintf('%s/%s/applications/PARTNER FOLDER - %s', [
            getCurrentTenantSubDomain(),
            $this->application->group_id,
            $this->application->guid,
        ]), $this->parentFolderId);

        $b2cFolder = $box->createNestedFolder('CLIENT FILES', $b2bFolder->id);

        $this->application->box()->updateOrCreate([], [
            'folder' => $b2bFolder->id,
            'b2c_folder' => $b2cFolder->id,
        ]);
    }

    public function middleware(): array
    {
        return [
            new WithoutOverlapping($this->application->id)->expireAfter(60),
        ];
    }
}
