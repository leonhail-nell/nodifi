<?php

namespace Tests\Feature\Box;

use App\Box\Jobs\ProcessBoxSignWebhook;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

class WebhookTest extends TenantedTestCase
{
    /** @test */
    public function it_accepts_inbound_requests()
    {
        Bus::fake();

        $this->post(route('webhook-client-box-sign'), [], [
            'box-signature-primary' => hash_hmac('sha256', '', env('BOX_WEBHOOK_CLIENT_SECRET')),
        ])->assertOk();
    }

    /** @test */
    public function it_dispatches_the_correct_job()
    {
        Bus::fake();

        $this->post(route('webhook-client-box-sign'), [], [
            'box-signature-primary' => hash_hmac('sha256', '', env('BOX_WEBHOOK_CLIENT_SECRET')),
        ])->assertOk();

        Bus::assertDispatched(ProcessBoxSignWebhook::class);
    }

    /** @test */
    public function it_updates_the_privacy_disclosure_once_signed()
    {
        $this->freezeSecond();

        $privacyDisclosure = PrivacyDisclosure::factory()->current()->create([
            'document_id' => '9a1b0563-0877-4874-a0ac-8eace7660e29',
        ]);

        $body = $this->fixture('box/webhook-sign-completed', false);

        $this->post(route('webhook-client-box-sign'), json_decode($body, true), [
            'box-signature-primary' => hash_hmac('sha256', '', env('BOX_WEBHOOK_CLIENT_SECRET')),
        ])->assertOk();

        $this->assertEquals(Date::now(), $privacyDisclosure->refresh()->signed_at);

    }

}
