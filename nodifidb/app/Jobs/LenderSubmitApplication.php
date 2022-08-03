<?php

namespace App\Jobs;

use App\Models\Application\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;

class LenderSubmitApplication implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Application $application;

    public string $lenderSlug;

    public string $lenderClass;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Application $application, string $lenderSlug, string $lenderClass)
    {
        $this->application = $application;
        $this->lenderSlug = $lenderSlug;
        $this->lenderClass = $lenderClass;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        App::make($this->lenderClass, [
            'application' => $this->application,
            'lenderSlug' => $this->lenderSlug,
        ])->run();
    }
}
