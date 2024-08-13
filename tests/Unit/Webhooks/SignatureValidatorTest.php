<?php

declare(strict_types=1);

use App\Webhooks\SignatureValidators\BoxSignatureValidator;
use Illuminate\Http\Request;
use Spatie\WebhookClient\WebhookConfig;
use Tests\TestCase;

uses(TestCase::class);

// Known working fixtures taken from Box SDK:
// https://github.com/box/box-node-sdk/blob/22384abc3abbc35800cbcdea7c7eb9a452cc4859/tests/lib/managers/webhooks-test.js#L319
const SIGNATURE_VALIDATOR_TEST_BODY = '{"type":"webhook_event","webhook":{"id":"1234567890"},"trigger":"FILE.UPLOADED","source":{"id":"1234567890","type":"file","name":"Test.txt"}}';
const SIGNATURE_VALIDATOR_TEST_HEADERS = [
    'box-delivery-id' => 'f96bb54b-ee16-4fc5-aa65-8c2d9e5b546f',
    'box-delivery-timestamp' => '2020-01-01T00:00:00-07:00',
    'box-signature-algorithm' => 'HmacSHA256',
    'box-signature-primary' => '6TfeAW3A1PASkgboxxA5yqHNKOwFyMWuEXny/FPD5hI=',
    'box-signature-secondary' => 'v+1CD1Jdo3muIcbpv5lxxgPglOqMfsNHPV899xWYydo=',
    'box-signature-version' => '1',
];
const SIGNATURE_VALIDATOR_TEST_HEADERS_WITH_INVALID_SIGNATURE = [
    'box-delivery-id' => 'f96bb54b-ee16-4fc5-aa65-8c2d9e5b546f',
    'box-delivery-timestamp' => '2020-01-01T00:00:00-07:00',
    'box-signature-algorithm' => 'HmacSHA256',
    'box-signature-primary' => '6TfeAW3A1PASkgboxxA5yqHNKOwFyMWuEXnw/FPD5hI=',
    'box-signature-secondary' => 'v+1CD1Jdo3muIcbpv5lxxgPglOqMfsNHPV899xWYydo=',
    'box-signature-version' => '1',
];
const SIGNATURE_VALIDATOR_TEST_PRIMARY_SIGNATURE_KEY = 'SamplePrimaryKey';

it('validates a signed request', function () {
    $signatureValidator = new BoxSignatureValidator();

    $webhookConfig = new WebhookConfig([
        'signing_secret' => SIGNATURE_VALIDATOR_TEST_PRIMARY_SIGNATURE_KEY,
    ] + config('webhook-client.configs.0'));

    $request = Request::create(
        uri: '',
        content: SIGNATURE_VALIDATOR_TEST_BODY
    );
    $request->headers->add(SIGNATURE_VALIDATOR_TEST_HEADERS);

    $this->assertTrue($signatureValidator->isValid(
        $request,
        $webhookConfig
    ));
});

it('fails a badly signed request', function () {
    $signatureValidator = new BoxSignatureValidator();

    $webhookConfig = new WebhookConfig([
        'signing_secret' => SIGNATURE_VALIDATOR_TEST_PRIMARY_SIGNATURE_KEY,
    ] + config('webhook-client.configs.0'));

    $request = Request::create(
        uri: '',
        content: SIGNATURE_VALIDATOR_TEST_BODY
    );
    $request->headers->add(SIGNATURE_VALIDATOR_TEST_HEADERS_WITH_INVALID_SIGNATURE);

    $this->assertFalse($signatureValidator->isValid(
        $request,
        $webhookConfig
    ));
});
