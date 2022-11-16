<?php

namespace App\Jobs;

use App\Http\Controllers\BoxController;
use App\Models\Application\Box;
use Illuminate\Bus\Queueable;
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
        $boxJob = new BoxController();
        $box = new Box();
        $result = $boxJob->createFolder($this->applicationId, $this->domain);

        foreach ($result as $key => $value) {
            $box->{$key} = $value;
        }

        $box->application_id = $this->applicationId;
        $box->save();
        // uncomment next line for debugging purposes
        // Log::debug('Box Job executed with result: '. json_encode($result));
    }
}
