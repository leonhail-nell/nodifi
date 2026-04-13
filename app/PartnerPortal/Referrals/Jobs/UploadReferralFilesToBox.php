<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Jobs;

use App\Box\Box;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Lead;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\Backoff;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Queue\Attributes\WithoutRelations;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

#[Tries(3)]
#[Backoff(10)]
final class UploadReferralFilesToBox implements ShouldQueue
{
    use Queueable;

    public function __construct(
        #[WithoutRelations] private readonly Lead $lead,
    ) {}

    public function handle(Box $box): void
    {
        if (app()->isLocal()) {
            return;
        }

        $application = $this->lead->applicationOrFail();

        retry(
            [100, 500, 1500],
            fn () => CreateFoldersForApplication::dispatchSync($application)
        );

        $applicationFolder = $application->refresh()->box?->folder;

        throw_unless(
            $applicationFolder,
            new RuntimeException('The referral application does not have a Box folder.'),
        );

        $referralFilesFolder = $box->createNestedFolder('Referral Files', $applicationFolder)->id;

        $this->lead->getFiles()->each(function (string $path) use ($box, $referralFilesFolder) {
            $content = Storage::get($path);

            if (blank($content)) {
                Log::warning('Referral file not found on disk, skipping.', [
                    'path' => $path,
                    'leadId' => $this->lead->id,
                ]);

                return;
            }

            $box->uploadFromContent(
                filename: basename($path),
                content: $content,
                destinationFolderId: $referralFilesFolder,
            );
        });
    }
}
