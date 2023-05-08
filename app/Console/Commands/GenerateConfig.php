<?php

namespace App\Console\Commands;

use App\Jobs\GenerateFlowConfig;
use Illuminate\Console\Command;

class GenerateConfig extends Command
{
    protected $signature = 'flow:config {--tenants=} {--id=}'; // or use an arg instead of an opt

    protected $description = 'Generates A Flex Config and saves it in Flows';

    public function handle(): void
    {
        GenerateFlowConfig::dispatch($this->option('tenants'), $this->option('id'));

        $this->info("Dispatched config {$this->option('id')} to be generated for tenant {$this->option('tenants')}");
    }
}
