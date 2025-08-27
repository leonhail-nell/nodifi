<?php

declare(strict_types=1);

namespace App\Documents\Jobs;

use App\Box\Box;
use App\Data\Set;
use App\Documents\Exceptions\SendBoxSignFailed;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application as Models;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SendBidDocumentToSign implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    private int $tempFolderId;

    public function __construct(public Models\Application $application)
    {
        $this->tempFolderId = (int) config('boxapi.temp_folder_id');
        $this->application = $application;
    }

    public function handle(Box $box)
    {
        throw_if($this->application->isGuest(), SendBoxSignFailed::noOwner($this->application));

        $applicants = $this->application->bid->borrowers()->toArray();

        throw_unless($this->application->box->folder, SendBoxSignFailed::noBoxFolder($this->application));

        // Get a set of valid email recipients
        $emails = array_filter(
            (new Set($this->application->owner?->email, array_column($applicants, 'email')))->all(),
            fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL) !== false
        );

        throw_if(Arr::first($emails) !== $this->application->owner?->email, SendBoxSignFailed::noRecipients($this->application));

        throw_if(empty($emails), SendBoxSignFailed::noRecipients($this->application));

        $path = $this->fetchBidDocument();

        throw_if(is_null($path), SendBoxSignFailed::noDocument($this->application));

        // Upload files to box
        $bidFile = $box->uploadFromStorage(
            $path,
            $this->tempFolderId,
        );

        // Create a sign request
        $signRequest = $box->createSignRequest(
            email: $emails,
            fileIds: [$bidFile?->id],
            destinationFolderId: $this->application->box?->folder,
            recipients: [],
        );

        $this->application->bid->update([
            'document_id' => $signRequest?->id,
            'document_sent_at' => Date::now(),
        ]);

        Log::info('BID Document Sign Request ', [
            'application' => $this->application->id,
            'sign request' => $signRequest,
        ]);
    }

    private function fetchBidDocument(): ?string
    {
        $path = collect(Storage::files("files/bids/{$this->application->guid}"))
            ->filter(fn ($file) => basename($file), $this->application->bid->bidFilename)
            ->sortBy(fn ($file) => Str::afterLast($file, '-'))
            ->last() ?? null;

        Log::info('Fetching BID Document URI:', [
            'file_url' => $this->application->bid?->getRawOriginal('file_url'),
            'resolved_path' => $path,
        ]);

        return $path;
    }
}
