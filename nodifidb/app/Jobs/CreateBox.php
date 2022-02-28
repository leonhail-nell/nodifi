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

    private $appicationId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($applicationId)
    {
        $this->appicationId = $applicationId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $result = [$this->appicationId];
        $box = new BoxController();
        $result = $box->createFolder($this->appicationId);
        Log::error('Box Job executed with result: '. json_encode($result));
    }
}
