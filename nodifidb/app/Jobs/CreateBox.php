<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Http\Controllers\BoxController;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CreateBox implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $applicationId;
    private $domain;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($applicationId, $domain)
    {
        $this->applicationId = $applicationId;
        $this->domain = $domain;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $result = [$this->applicationId];
        $box = new BoxController();
        $result = $box->createFolder($this->applicationId, $this->domain);
        // uncomment next line for debugging purposes
        // Log::debug('Box Job executed with result: '. json_encode($result));
    }
}
