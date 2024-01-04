<?php

declare(strict_types=1);

namespace App\Webhooks\SignatureValidators;

use Illuminate\Http\Request;
use Spatie\WebhookClient\Exceptions\InvalidConfig;
use Spatie\WebhookClient\SignatureValidator\SignatureValidator;
use Spatie\WebhookClient\WebhookConfig;

/**
 * A simple implementation of:
 *
 * https://developer.box.com/guides/webhooks/v2/signatures-v2/#manual-signature-verification
 */
class BoxSignatureValidator implements SignatureValidator
{
    private const DELIVERY_TIME_HEADER = 'box-delivery-timestamp';

    public function isValid(Request $request, WebhookConfig $config): bool
    {
        if (! $signature = $request->header($config->signatureHeaderName)) {
            return false;
        }

        if (! $timestamp = $request->header(static::DELIVERY_TIME_HEADER)) {
            return false;
        }

        if (empty($signingSecret = $config->signingSecret)) {
            throw InvalidConfig::signingSecretNotSet();
        }

        $hmac = hash_hmac(
            algo: 'sha256',
            key: $signingSecret,
            data: "{$request->getContent()}{$timestamp}",
            binary: true
        );

        return hash_equals(base64_encode($hmac), $signature);
    }
}
