<?php

declare(strict_types=1);

namespace App\Jobs\Ultimo;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use App\Models\Ultimo\Opportunity;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncApplicationToUltimo implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(private Application $application)
    {
        $config = config('database.connections.ultimo');

        config()->set('database.connections.soql', $config);
        config()->set('eloquent_sf.forrest.credentials', $config);
        config()->set('forrest.credentials', $config);
    }

    public function handle(): void
    {
        if (! $this->application->group->usesUltimoCrm()) {
            return;
        }

        $opportunity = Opportunity::firstWhere('NodifiApplicationExternalID__c', $applicationId = (string) $this->application->id);

        if (! $opportunity) {
            Log::error("Opportunity for {$applicationId} not found.");

            return;
        }

        $opportunity->update([
            'Lender__c' => $this->application->loan?->actualLender?->name,
            'Amount' => $this->application->loan?->actual_broker_commission_inc_gst,
            'NetAmountFinanced__c' => $this->application->loan?->actual_naf,
            'StageName' => $this->application->status,
            'SubStage__c' => $this->application->stage,
        ]);
    }
}
