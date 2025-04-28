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

    public function __construct(
        protected Models\Box $destination,
        protected string $url,
        protected string $filename,
    ) {}

    public function handle(Box $box): ?File
    {
        if ($this->batch()?->cancelled()) {
            return null;
        }

        info('Uploading {file} to Box {folder}', [
            'file' => $this->filename,
            'folder' => $this->destination->folder,
        ]);

        if (blank($this->destination->folder)) {
            info('Box folder for {application} does not exist. Releasing.', [
                'application' => $this->destination->application_id,
            ]);

            $this->release(10);

            return null;
        }

        if (filter_var($this->url, FILTER_VALIDATE_URL) === false) {
            info('Not uploading {filename} to folder {folder}. Invalid URL.', [
                'application' => $this->destination->application_id,
                'filename' => $this->filename,
                'folder' => $this->destination->folder,
            ]);

            return null;
        }

        return $box->uploadFromContent(
            filename: $this->filename,
            content: Http::get($this->url)->body(),
            destinationFolderId: $this->destination->folder
        );
    }
}
