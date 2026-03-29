<?php

namespace App\Box\Jobs;

use App\Box\Box;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use App\Models\Application\Box as BoxModel;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\Attributes\WithoutRelations;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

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

        if ($this->application->box?->folder) {
            return;
        }

        $b2bFolderName = sprintf('PARTNER FOLDER - %s', $this->application->guid);
        $b2cFolderName = 'CLIENT FILES';

        $path = vsprintf('%s/%s/applications/%s/%s', [
            getCurrentTenantSubDomain(),
            $this->application->group_id,
            $b2bFolderName,
            $b2cFolderName,
        ]);

        $folderId = $this->parentFolderId;
        $hasEncounteredFolderLock = false;

        $boxFolders = Str::of($path)->explode('/')->mapWithKeys(function ($folder) use (&$folderId, $path, $box, &$hasEncounteredFolderLock) {
            if ($hasEncounteredFolderLock) {
                return [];
            }

            $folderId = Cache::remember(
                sprintf('box.%s.%s', $folderId, $folder),
                null,
                fn () => $box->createFolder($folder, $folderId)?->id,
            );

            throw_unless(filled($folderId), new Exception("Unable to create Box hierarchy ({$path}) ({$folderId})"));

            $hasEncounteredFolderLock = $folderId === 0;

            return [$folder => $folderId];
        });

        if ($hasEncounteredFolderLock) {
            return;
        }

        $this->application->box()->save(tap(
            $this->application->box ?? BoxModel::make(),
            function ($box) use ($boxFolders, $b2bFolderName, $b2cFolderName) {
                $box->folder = data_get($boxFolders, $b2bFolderName);
                $box->b2c_folder = data_get($boxFolders, $b2cFolderName);
            }
        ));
    }
}
