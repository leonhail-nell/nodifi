<?php

namespace App\Jobs\Salesforce;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Nodifi\Services\SalesforceLeadToCaseService;

class ScenarioCompleted implements ShouldQueue
{

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $application, $sub, $leads;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($leads)
    {
        $this->leads = $leads;
        $this->application = $leads->application;

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        SalesforceLeadToCaseService::pushToSalesforce($this->lead);
      
    }

}
?>