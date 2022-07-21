<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Application\Application;

class LenderSubmitApplication implements ShouldQueue
{
    protected Application $application;
    
    protected string $lenderSlug;
    
    protected string $lenderClass;
    
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
        $class = $this->lenderClass;
        $lender = new $class($this->application, $this->lenderSlug);
        $lenderRes = $lender->run();
    }
}
