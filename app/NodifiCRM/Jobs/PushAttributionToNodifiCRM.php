<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\NodifiCRM\Data\AttributionData;
use App\Salesforce\SalesforceApi;
use Exception;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\Attributes\Queue;
use Illuminate\Support\Facades\Log;
use Saloon\Exceptions\Request\RequestException;

#[Queue('nodificrm')]
class PushAttributionToNodifiCRM extends NodifiCrmJob implements ShouldQueue
{
    public function __construct(public AttributionData $data) {}

    public function handle(SalesforceApi $salesforce): void
    {
        $payload = array_filter($this->data->toArray());

        try {
            Log::info('Push Attribution to NodifiCRM', ['data' => $payload]);

            $response = $salesforce->createRecord('Inbound_Attribution_Event__c', $payload);

            Log::info('Attribution pushed to NodifiCRM', ['response' => $response, 'data' => $payload]);
        } catch (RequestException $e) {
            Log::info('Attribution not pushed to NodifiCRM', ['response' => $e->getResponse()->body(), 'data' => $payload]);
        } catch (Exception $e) {
            Log::error('Error pushing attribution to NodifiCrm', [
                'message' => $e->getMessage(),
                'response' => $e instanceof ClientException ? $e->getResponse()->getBody() : '',
                'data' => $this->data->toArray(),
            ]);
        }
    }
}
