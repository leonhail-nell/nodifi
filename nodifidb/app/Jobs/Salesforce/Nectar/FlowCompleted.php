<?php

namespace App\Jobs\Salesforce\Nectar;

use App\Events\Application\Submitted as AppSubmitted;
use App\Http\Controllers\EmailController;
use App\Nodifi\SalesforcePush;
use App\Nodifi\Services\MappingService;
use App\Traits\EmailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class FlowCompleted extends SalesforcePush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, EmailData;

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Log::info('Nectar Flow Completed');
    }

}