<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;

class MarkPrivacyAsSigned implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(public int $signRequestId)
    {
        //
    }

    public function handle(): void
    {
        PrivacyDisclosure::firstWhere('document_id', $this->signRequestId)->update(['signed_at' => Date::now()]);
    }
}
