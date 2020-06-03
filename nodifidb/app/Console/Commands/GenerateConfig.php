<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Helpers\Console;
use App\Models\Flex\Flow;

class GenerateConfig extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'flow:config {--id=}'; // or use an arg instead of an opt

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates A Flex Config and saves it in Flows';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $flowId = $this->option('id');

        // return json_encode() in config function
        $config = Flow::config($flowId);

        $flow = Flow::find($flowId);
        $flow->config = $config;

        if ($flow->save()) {
            Console::success("Success: Config generated and saved in flows.config for record with id: {$flowId}.");
        } else {
            Console::alert("Config was not saved.");
        }

    }
}
