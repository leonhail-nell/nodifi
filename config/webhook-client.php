<?php

use App\Box\Jobs\ProcessBoxSignWebhook;
use App\Leads\Webhooks\BrokerWebsiteGravityFormWebhook;
use App\Leads\Webhooks\UnbounceWebhook;
use App\Webhooks\SignatureValidators\BoxSignatureValidator;
use App\Webhooks\SignatureValidators\SecretSignatureValidator;
use Spatie\WebhookClient\Models\WebhookCall;
use Spatie\WebhookClient\WebhookProfile\ProcessEverythingWebhookProfile;
use Spatie\WebhookClient\WebhookResponse\DefaultRespondsTo;

return [
    'configs' => [
        [
            'name' => 'box-sign',
            'signing_secret' => env('BOX_WEBHOOK_CLIENT_SECRET'),
            'signature_header_name' => 'box-signature-primary',
            'signature_validator' => BoxSignatureValidator::class,
            'webhook_profile' => ProcessEverythingWebhookProfile::class,
            'webhook_response' => DefaultRespondsTo::class,
            'webhook_model' => WebhookCall::class,
            'store_headers' => ['*'],
            'process_webhook_job' => ProcessBoxSignWebhook::class,
        ],
        [
            'name' => 'leads.gravity-forms-broker-websites',
            'signing_secret' => env('BROKER_WEBSITE_WEBHOOK_SECRET'),
            'signature_header_name' => 'x-api-key',
            'signature_validator' => SecretSignatureValidator::class,
            'webhook_profile' => ProcessEverythingWebhookProfile::class,
            'webhook_response' => DefaultRespondsTo::class,
            'webhook_model' => WebhookCall::class,
            'store_headers' => ['*'],
            'process_webhook_job' => BrokerWebsiteGravityFormWebhook::class,
        ],
        [
            'name' => 'leads.unbounce',
            'signing_secret' => env('UNBOUNCE_WEBHOOK_SECRET'),
            'signature_header_name' => 'x-api-key',
            'signature_validator' => SecretSignatureValidator::class,
            'webhook_profile' => ProcessEverythingWebhookProfile::class,
            'webhook_response' => DefaultRespondsTo::class,
            'webhook_model' => WebhookCall::class,
            'store_headers' => ['*'],
            'process_webhook_job' => UnbounceWebhook::class,
        ],
    ],
    'delete_after_days' => null,
];
