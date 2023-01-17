<?php

namespace App\Jobs;

use App\Models\Flex\Flow;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateFlowConfig implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $flow;

    public string $tenant;

    public function __construct(string $tenant, int $flow)
    {
        $this->tenant = $tenant;
        $this->flow = $flow;
    }

    public function handle()
    {
        /**
         * @psalm-suppress InternalMethod
         */
        tenancy()->find($this->tenant)->run(function () {
            Flow::where('id', $this->flow)->update([
                'config' => Flow::configuration($this->flow),
            ]);
        });
    }
}
