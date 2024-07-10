<?php

declare(strict_types=1);

namespace App\Documents\Jobs;

use App\Events\FileNote\Created;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\FileNote;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Vinkla\Hashids\Facades\Hashids;

class CreateLevinFileNoteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(public readonly PrivacyDisclosure $privacyDisclosure)
    {
    }

    public function handle(
    ) {
        if ($this->privacyDisclosure->application->creditOfficer) {
            $assisterSubmission = $this->privacyDisclosure->application->getActiveAssisterSubmission();

            if (! $assisterSubmission) {
                return;
            }

            $opportunityId = data_get($assisterSubmission->external_data, 'sf-application-number');

            if (! $opportunityId) {
                return;
            }

            // Yes, this is awful and will be removed when we decomission Levin.
            $fileNote = FileNote::create([
                'application_id' => $this->privacyDisclosure->application_id,
                'sf_creator_name' => $this->privacyDisclosure->application->creditOfficer->username,
                'sf_comment_body' => vsprintf('Privacy Sent to %s - %s', [
                    $this->privacyDisclosure->recipient->name(),
                    vsprintf('%s/%s/%s', [
                        getNodifiDataUrl(),
                        'privacy',
                        Hashids::encode($this->privacyDisclosure->id),
                    ]),
                ]),
            ]);

            event(new Created($fileNote, $this->privacyDisclosure->application, $assisterSubmission));
        }
    }
}
