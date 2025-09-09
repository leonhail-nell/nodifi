<?php

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Flex\Flow;
use Database\Seeders\Flex\V1\FlexSeeder;
use Database\Seeders\Flex\V1\Flows\FlowSeeder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;

class HydrateFlexConfig implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct() {}

    public function handle(): void
    {
        // Setup flex (seed and generate config)
        foreach ([FlexSeeder::class, FlowSeeder::class] as $class) {
            Artisan::call('db:seed', [
                '--class' => $class,
                '--force' => true,
            ]);
        }

        Flow::pluck('id')->each(
            fn (int $flow) => GenerateFlowConfig::dispatch($flow)
        );
    }
}
