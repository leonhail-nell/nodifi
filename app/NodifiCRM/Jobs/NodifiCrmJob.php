<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\Jobs\Concerns\TagsJobs;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

abstract class NodifiCrmJob
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct()
    {
        $this->onQueue('nodificrm');
    }
}
