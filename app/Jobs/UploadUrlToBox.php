<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Box\Box;
use App\Box\DataTransferObjects\File;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application as Models;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class UploadUrlToBox implements ShouldQueue
{
    use Batchable;
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TagsJobs;

    protected Models\Box $box;

    public function __construct(
        protected Models\Application $application,
        protected string $url,
        protected string $filename,
    ) {}

    public function handle(Box $box): ?File
    {
        if ($this->batch()?->cancelled()) {
            return null;
        }

        if ($this->ensureBoxFolderExists() === false) {
            $this->release(10);

            return null;
        }

        if (filter_var($this->url, FILTER_VALIDATE_URL) === false) {
            info('Not uploading {filename} to folder {folder}. Invalid URL.', [
                'application' => $this->application->id,
                'filename' => $this->filename,
                'folder' => $this->box->folder,
            ]);

            return null;
        }

        if (is_null($this->box->folder)) {
            info('Box folder for {application} does not exist. Releasing.', [
                'application' => $this->application->id,
            ]);

            $this->release(10);

            return null;
        }

        info('Uploading {file} to Box {folder}', [
            'file' => $this->filename,
            'folder' => $this->box->folder,
        ]);

        return $box->uploadFromContent(
            filename: $this->filename,
            content: Http::get($this->url)->body(),
            destinationFolderId: $this->box->folder
        );
    }

    private function ensureBoxFolderExists(): bool
    {
        if (is_null($this->application->box)) {
            info('Box relationship for {application} does not exist. Releasing.', [
                'application' => $this->application->id,
            ]);

            return false;
        }

        $this->box = $this->application->box;

        return true;
    }
}
