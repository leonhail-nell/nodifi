<?php

namespace App\Jobs;

use App\Http\Controllers\BoxController;
use App\Models\Application\Application;
use App\Models\Application\Box;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;

class CreateBox implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $applicationId;

    public string $domain;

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
        $application = Application::find($this->applicationId);

        $box = $application->box()->exists() ? $application->box : App::make(Box::class);

        if(!blank($box->folder)){
            return;
        }
        
        $result = App::make(BoxController::class)->createFolder($this->applicationId, $this->domain);

        array_walk($result, function ($item, $key) use (&$box) {
            $box->{$key} = $item;
        });

        $box->application_id = $this->applicationId;
        $box->save();

    }
}
