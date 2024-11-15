<?php

declare(strict_types=1);

namespace App\PositiveSalaryPackaging\Jobs;

use App\Jobs\Concerns\TagsJobs;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

abstract class PspJob
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;
}
