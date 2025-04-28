<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Jobs\UploadPrivacyFromUrlToBox;
use App\Jobs\UploadUrlToBox;
use App\Nodifi\Lixi\Resources\Package\Attachment;
use Illuminate\Support\Facades\Bus;

class AssociateAttachments extends LixiAction
{
    public function execute(): void
    {
        if (is_null($box = $this->getApplication()->box)) {
            return;
        }

        $delay = now()->addMinute();

        Bus::batch(
            $this->getPackage()->attachments()
                ->reject(fn (Attachment $attachment) => blank($attachment->URI))
                ->map(function (Attachment $attachment) use ($box, $delay) {
                    if (collect($attachment->content)->first()?->isPrivacyGuide()) {
                        return (new UploadPrivacyFromUrlToBox(
                            application: $this->getApplication(),
                            url: (string) $attachment->URI,
                            filename: "{$attachment->uniqueID}_{$attachment->filename}"
                        ))->delay($delay);
                    }

                    return (new UploadUrlToBox(
                        destination: $box,
                        url: (string) $attachment->URI,
                        filename: "{$attachment->uniqueID}_{$attachment->filename}"
                    ))->delay($delay);
                })
        )
            ->name("Fetch Lixi application attachments `{$this->getPackage()->package->uniqueID}`")
            ->dispatch();
    }
}
