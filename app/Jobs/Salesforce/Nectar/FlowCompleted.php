<?php

namespace App\Jobs\Salesforce\Nectar;

use App\Events\Application\Submitted as AppSubmitted;
use App\Jobs\Concerns\TagsJobs;
use App\Nodifi\Salesforce\DataTransferObjects\Nectar\SalesforceOpportunity;
use App\Nodifi\SalesforcePush;
use App\Traits\EmailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Throwable;

class FlowCompleted extends SalesforcePush implements ShouldQueue
{
    use Dispatchable, EmailData, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    protected SalesforceOpportunity $opportunity;

    public function handle(): void
    {
        $this->opportunity = SalesforceOpportunity::fromOpportunity(
            $this->application,
            $this->assister,
        );

        try {
            $sfOpportunity = $this->salesforce->fetchOpportunity($this->opportunity->toArray());
            $sfOpportunityId = $this->getSalesforceOpportunityId($sfOpportunity);

            $this->success($sfOpportunityId, 'Opportunity');

            event(new AppSubmitted($this->application, $this->auth, [
                'ip' => $this->ip,
                'flow' => $this->flow,
                'client' => $this->client,
            ]));
        } catch (Throwable $e) {
            $this->failed('Opportunity');

            Log::error('Salesforce data push failed', [
                'error' => $e->getMessage(),
                'application' => $this->application->id,
            ]);
        }
    }

    private function isActiveOpportunity($sfOpportunity): bool
    {
        return in_array($sfOpportunity[0]['StageName'] ?? null, [
            'Closed Lost',
            'Closed Won',
        ]);
    }

    private function updateActiveOpportunity(array|bool|null $opportunity): ?string
    {
        return (string) tap($opportunity[0]['Id'] ?? null, function (?string $id): void {
            $this->salesforce->updateSalesforceObj(
                'Opportunity',
                array_merge(['Id' => $id], Arr::except($this->opportunity->toArray(), ['StageName', 'Sub_Stage__c'])),
                $this->application
            );
        });
    }

    private function getSalesforceOpportunityId($opportunity)
    {
        return match (true) {
            $this->isActiveOpportunity($opportunity) === false => $this->updateActiveOpportunity($opportunity),
            default => $this->salesforce->insertSalesforceObj(
                'Opportunity',
                $this->opportunity->toArray(),
                $this->application,
            )
        };
    }
}
