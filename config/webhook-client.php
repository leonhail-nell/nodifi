<?php

use App\Box\Jobs\ProcessBoxSignWebhook;
use Spatie\WebhookClient\Models\WebhookCall;
use Spatie\WebhookClient\SignatureValidator\DefaultSignatureValidator;
use Spatie\WebhookClient\WebhookProfile\ProcessEverythingWebhookProfile;
use Spatie\WebhookClient\WebhookResponse\DefaultRespondsTo;

return [
    'configs' => [
        [
            'name' => 'box-sign',
            'signing_secret' => env('BOX_WEBHOOK_CLIENT_SECRET'),
            'signature_header_name' => 'box-signature-primary',
            'signature_validator' => DefaultSignatureValidator::class,
            'webhook_profile' => ProcessEverythingWebhookProfile::class,
            'webhook_response' => DefaultRespondsTo::class,
            'webhook_model' => WebhookCall::class,
            'store_headers' => ['*'],
            'process_webhook_job' => ProcessBoxSignWebhook::class,
        ],
    ],
    'delete_after_days' => null,
];
