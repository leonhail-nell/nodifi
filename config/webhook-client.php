<?php

use App\Box\Jobs\ProcessBoxSignWebhook;
use App\Leads\Webhooks\LeadWebhook;
use App\Leads\Webhooks\Profile\GravityLeadProfile;
use App\Leads\Webhooks\Profile\UnbounceLeadProfile;
use App\PositiveSalaryPackaging\Webhooks\Jobs\PspWebhook;
use App\PositiveSalaryPackaging\Webhooks\Profile\PspProfile;
use App\Webhooks\SignatureValidators\BoxSignatureValidator;
use App\Webhooks\SignatureValidators\SecretSignatureValidator;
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
            'webhook_profile' => GravityLeadProfile::class,
            'webhook_response' => DefaultRespondsTo::class,
            'webhook_model' => WebhookCall::class,
            'store_headers' => ['*'],
            'process_webhook_job' => LeadWebhook::class,
        ],
        [
            'name' => 'leads.unbounce',
            'signing_secret' => env('UNBOUNCE_WEBHOOK_SECRET'),
            'signature_header_name' => 'x-api-key',
            'signature_validator' => SecretSignatureValidator::class,
            'webhook_profile' => UnbounceLeadProfile::class,
            'webhook_response' => DefaultRespondsTo::class,
            'webhook_model' => WebhookCall::class,
            'store_headers' => ['*'],
            'process_webhook_job' => LeadWebhook::class,
        ],
        [
            'name' => 'applications.psp',
            'signature_header_name' => 'Signature',
            'signing_secret' => env('PSP_WEBHOOK_SECRET'),
            'signature_validator' => DefaultSignatureValidator::class,
            'webhook_profile' => PspProfile::class,
            'webhook_response' => DefaultRespondsTo::class,
            'webhook_model' => WebhookCall::class,
            'store_headers' => ['*'],
            'process_webhook_job' => PspWebhook::class,
        ],
    ],
    'delete_after_days' => null,
];
