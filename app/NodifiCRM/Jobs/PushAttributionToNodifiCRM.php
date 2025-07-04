<?php

declare(strict_types=1);

namespace App\NodifiCRM\Jobs;

use App\NodifiCRM\Data\AttributionData;
use Exception;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Client;

class PushAttributionToNodifiCRM extends NodifiCrmJob implements ShouldQueue
{
    public $queue = 'nodificrm';

    public function __construct(public AttributionData $data) {}

    public function handle(Client $salesforce): void
    {
        try {
            $payload = array_filter($this->data->toArray());

            Log::info('Push Attribution to NodifiCRM', ['data' => $payload]);

            $response = $salesforce->sobjects('Inbound_Attribution_Event__c', [
                'method' => 'POST',
                'body' => $payload,
            ]);

            if (data_get($response, 'success') === true) {
                Log::info('Attribution pushed to NodifiCRM', ['response' => $response, 'data' => $payload]);
            } else {
                Log::info('Attribution not pushed to NodifiCRM', ['response' => $response, 'data' => $payload]);
            }
        } catch (Exception $e) {
            Log::error('Error pushing attribution to NodifiCrm', [
                'message' => $e->getMessage(),
                'response' => $e instanceof ClientException ? $e->getResponse()->getBody() : '',
                'data' => $this->data->toArray(),
            ]);
        }
    }
}
