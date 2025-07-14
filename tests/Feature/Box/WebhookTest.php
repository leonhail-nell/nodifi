<?php

declare(strict_types=1);

namespace Tests\Feature\Box;

use App\Box\Jobs\ProcessBoxSignWebhook;
use App\Models\Application\Bid;
use App\Models\Application\BrokerAcknowledgement;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('accepts inbound requests', function () {
    Bus::fake();

    $this->post(route('webhook-client-box-sign'), [], [
        'box-delivery-timestamp' => '2020-01-01',
        'box-signature-primary' => signBoxWebhookContent(),
    ])->assertOk();
});

it('dispatches the correct job', function () {
    Bus::fake();
    $this->freezeSecond();

    $this->post(route('webhook-client-box-sign'), [], [
        'box-delivery-timestamp' => '2020-01-01',
        'box-signature-primary' => signBoxWebhookContent(),
    ])->assertOk();

    Bus::assertDispatched(ProcessBoxSignWebhook::class);
});

it('updates the privacy disclosure once signed', function () {
    $this->freezeSecond();

    $privacyDisclosure = PrivacyDisclosure::factory()->current()->create([
        'document_id' => '9a1b0563-0877-4874-a0ac-8eace7660e29',
    ]);

    $body = $this->fixture('box/webhook-sign-completed', false);

    $this->post(route('webhook-client-box-sign'), json_decode($body, true), [
        'box-delivery-timestamp' => '2020-01-01',
        'box-signature-primary' => signBoxWebhookContent(),
    ])->assertOk();

    $this->assertEquals(Date::now(), $privacyDisclosure->refresh()->signed_at);
});

it('updates the broker acknowledgement once signed', function () {
    $this->freezeSecond();

    $brokerAcknowledgement = BrokerAcknowledgement::factory()->current()->create([
        'document_id' => '9a1b0563-0877-4874-a0ac-8eace7660e29',
    ]);

    $body = $this->fixture('box/webhook-sign-completed', false);

    $this->post(route('webhook-client-box-sign'), json_decode($body, true), [
        'box-delivery-timestamp' => '2020-01-01',
        'box-signature-primary' => signBoxWebhookContent(),
    ])->assertOk();
    $this->assertEquals(Date::now(), $brokerAcknowledgement->refresh()->signed_at);
});

it('updates the bid once signed', function () {
    $this->freezeSecond();

    $bid = Bid::factory()->sent()->create([
        'document_id' => '9a1b0563-0877-4874-a0ac-8eace7660e29',
    ]);

    $body = $this->fixture('box/webhook-sign-completed', false);

    $this->post(route('webhook-client-box-sign'), json_decode($body, true), [
        'box-delivery-timestamp' => '2020-01-01',
        'box-signature-primary' => signBoxWebhookContent(),
    ])->assertOk();
    $this->assertEquals(Date::now(), $bid->refresh()->document_signed_at);
});

function signBoxWebhookContent(string $content = '', string $timestamp = '2020-01-01'): string
{
    return base64_encode(hash_hmac(
        algo: 'sha256',
        key: env('BOX_WEBHOOK_CLIENT_SECRET'),
        data: "{$content}{$timestamp}",
        binary: true
    ));
}
