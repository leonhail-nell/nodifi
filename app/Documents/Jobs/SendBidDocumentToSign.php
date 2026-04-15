<?php

declare(strict_types=1);

namespace App\Documents\Jobs;

use App\Box\Box;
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

        throw_unless($this->application->box->folder, SendBoxSignFailed::noBoxFolder($this->application));

        $emails = collect([
            $this->application->owner?->email,
            ...($this->application->bid?->borrowers()->pluck('email') ?? []),
        ])
            ->filter(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL) !== false)
            ->values()
            ->unique()
            ->all();

        throw_if(Arr::first($emails) !== $this->application->owner?->email, SendBoxSignFailed::noRecipients($this->application));

        throw_if(empty($emails), SendBoxSignFailed::noRecipients($this->application));

        $path = $this
            ->application
            ->bid
            ?->getRawOriginal('file_url');

        throw_if(is_null($path), SendBoxSignFailed::noDocument($this->application));

        // Upload files to box
        $bidFile = $box->uploadFromStorage(
            $path,
            $this->tempFolderId,
        );

        throw_if(empty($bidFile), SendBoxSignFailed::noSignRequest($this->application));

        // Create a sign request
        $signRequest = $box->createSignRequest(
            email: $emails,
            fileIds: [$bidFile->id],
            destinationFolderId: $this->application->box?->folder,
            recipients: [],
        );

        throw_if(empty($signRequest), SendBoxSignFailed::noSignRequest($this->application));

        $this->application->bid->update([
            'document_id' => $signRequest->id,
            'document_sent_at' => Date::now(),
        ]);

        Log::info('BID Document Sign Request ', [
            'application' => $this->application->id,
            'sign request' => $signRequest,
        ]);
    }
}
