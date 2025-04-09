<?php

declare(strict_types=1);

namespace App\Webhooks\Observers;

use App\Models\Application\FinancialLog;
use App\Models\Webhooks\WebhookSubscription;
use App\Webhooks\Concerns\DispatchesWebhook;
use App\Webhooks\Data\ReferralChanged;
use Illuminate\Support\Facades\Cache;
use Omniphx\Forrest\Client;
use Ramsey\Uuid\UuidInterface;

final class FinancialLogObserver
{
    /**
     * @use DispatchesWebhook<\App\Models\Application\FinancialLog>
     */
    use DispatchesWebhook;

    public function __construct(
        private readonly Client $salesforce,
    ) {}

    public function created(FinancialLog $financialLog): void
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

    public function updated(FinancialLog $financialLog): void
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
        return Cache::get('salesforce:nodificrm:opportunity:'.$applicationId, function () use ($applicationId) {
            $query = sprintf('SELECT Id from Opportunity WHERE NodifiApplication__c = \'%s\'', $applicationId);

            $result = $this->salesforce->query($query);

            return data_get($result, 'records.0.Id', '');
        });
    }

    private function getFinanceLogId(int $financeLogId): string
    {
        return Cache::get('salesforce:nodificrm:finance-log:'.$financeLogId, function () use ($financeLogId) {
            $query = sprintf('SELECT Id from FinanceLog__x WHERE Id__c = \'%s\'', $financeLogId);

            $result = $this->salesforce->query($query);

            return data_get($result, 'records.0.Id', '');
        });
    }
}
