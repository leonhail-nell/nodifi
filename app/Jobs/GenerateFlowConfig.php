<?php

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Flex\Flow;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateFlowConfig implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(public int $flow) {}

    public function handle(): void
    {
        Flow::where('id', $this->flow)->update([
            'config' => Flow::configuration($this->flow),
        ]);
    }
}
