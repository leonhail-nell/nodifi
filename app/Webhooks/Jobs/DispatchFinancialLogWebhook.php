<?php

declare(strict_types=1);

namespace App\Webhooks\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\FinancialLog;
use App\Models\Webhooks\WebhookSubscription;
use App\Webhooks\Concerns\DispatchesWebhook;
use App\Webhooks\Data\ReferralChanged;
use App\Webhooks\Enums\ReferralType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use myoutdeskllc\SalesforcePhp\SalesforceApi;
use Ramsey\Uuid\UuidInterface;
use RuntimeException;

final class DispatchFinancialLogWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    /**
     * @use DispatchesWebhook<FinancialLog>
     */
    use DispatchesWebhook;

    private SalesforceApi $salesforce;

    public function __construct(
        private readonly FinancialLog $financialLog,
        private readonly ReferralType $type,
    ) {}

    public function handle(SalesforceApi $salesforce): void
    {
        $this->salesforce = $salesforce;

        match ($this->type) {
            ReferralType::Created => $this->created($this->financialLog),
            ReferralType::Updated => $this->updated($this->financialLog),
        };
    }

    private function created(FinancialLog $financialLog): void
    {
        $this->dispatchWebhookForEvent(
            event: 'financial_log.created',
            financialLog: $financialLog,
            payloadFactory: fn (UuidInterface $uuid) => ReferralChanged::financialLogCreated(
                uuid: $uuid,
                financialLog: $financialLog,
                nodifiCrmFinanceLogId: $this->getFinanceLogId($financialLog->id),
                nodifiCrmOpportunityId: $this->getOpportunityId($financialLog->application->id)
            )
        );
    }

    private function updated(FinancialLog $financialLog): void
    {
        $this->dispatchWebhookForEvent(
            event: 'financial_log.updated',
            financialLog: $financialLog,
            payloadFactory: fn (UuidInterface $uuid) => ReferralChanged::financialLogUpdated(
                uuid: $uuid,
                financialLog: $financialLog,
                nodifiCrmFinanceLogId: $this->getFinanceLogId($financialLog->id),
                nodifiCrmOpportunityId: $this->getOpportunityId($financialLog->application->id)
            )
        );
    }

    private function dispatchWebhookForEvent(string $event, FinancialLog $financialLog, callable $payloadFactory): void
    {
        WebhookSubscription::where('group_id', $financialLog->application->group?->id)
            // Explicitly exclude MyCRM entries
            ->whereNotNull('group_id')
            ->active()
            ->forEvent($event)
            ->each(function (WebhookSubscription $webhookSubscription) use ($payloadFactory, $financialLog) {
                $this->dispatchWebhook(
                    subscription: $webhookSubscription,
                    payloadFactory: $payloadFactory,
                    model: $financialLog,
                );
            });
    }

    private function getOpportunityId(string $applicationId): string
    {
        return $this->getOrThrow(sprintf('SELECT Id from Opportunity WHERE NodifiApplication__c = \'%s\'', $applicationId));
    }

    private function getFinanceLogId(int $financeLogId): string
    {
        return $this->getOrThrow(sprintf('SELECT Id from FinanceLog__x WHERE Id__c = \'%s\'', $financeLogId));
    }

    private function getOrThrow(string $query): string
    {
        $result = $this->salesforce->executeQueryRaw($query);

        $id = data_get($result, 'records.0.Id');

        return filled($id) ? $id : throw new RuntimeException(sprintf('Unable to retrieve ID from NodifiCRM query: `%s`', $query));
    }
}
