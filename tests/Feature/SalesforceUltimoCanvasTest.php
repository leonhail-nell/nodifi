<?php

namespace Tests\Feature;

use App\Models\Application\Application;
use App\User;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group ExcludeParallel
 * @group Slow
 * @group SalesforceCanvas
 */
class SalesforceUltimoCanvasTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_requires_the_consumer_secret_to_be_set(): void
    {
        $payload = $this->canvasPayload([]);

        $this
            ->postJson(route('salesforce.canvas.application'), [
                'signed_request' => 'signature.'.base64_encode(json_encode($payload)),
            ])
            ->assertStatus(500);
    }

    /** @test */
    public function it_requires_the_signed_request_be_present_in_the_payload(): void
    {
        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('salesforce.canvas.application'), [
                'signed_request' => '',
            ])
            ->assertStatus(401);
    }

    /** @test */
    public function it_does_not_authorise_an_invalid_signed_request(): void
    {
        $payload = base64_encode(json_encode($this->canvasPayload([])));

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('salesforce.canvas.application'), [
                'signed_request' => "theSignatureIsMadeUpAndTheContextDoesntMatter.{$payload}",
            ])
            ->assertStatus(401);
    }

    /** @test */
    public function it_requires_a_valid_request_context(): void
    {
        $this
            ->withSalesforceSecret('super-secret')
            ->post(route('salesforce.canvas.application', [
                'signed_request' => $this->signedContext($this->canvasPayload([])),
            ]))
            ->assertSessionHasErrors([
                'user_id',
            ]);
    }

    /** @test */
    public function it_authorises_a_validly_signed_request(): void
    {
        $payload = $this->canvasPayload([
            'user_id' => ($user = User::factory()->active()->grouped()->create())->id,
            'guid' => ($application = Application::factory()->create())->guid,
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('salesforce.canvas.application', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectToRoute('inertia.applications.show', ['application' => $application, 'embed' => 'salesforce']);
    }

    /** @test */
    public function it_only_authorises_an_active_user(): void
    {
        $payload = $this->canvasPayload([
            'user_id' => User::factory()->inactive()->create()->id,
            'guid' => Application::factory()->create()->guid,
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->post(route('salesforce.canvas.application', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('user_id');
    }

    /** @test */
    public function it_requires_a_valid_application_guid(): void
    {
        $payload = $this->canvasPayload([
            'user_id' => User::factory()->active()->create()->id,
            'guid' => 'this is not a guid',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->post(route('salesforce.canvas.application', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('guid');
    }

    /** @test */
    public function it_requires_a_valid_tool(): void
    {
        $this->withoutExceptionHandling();

        $payload = $this->canvasPayload([
            'user_id' => User::factory()->active()->grouped()->create()->id,
            'tool' => 'brokerhub',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('salesforce.canvas.tool', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectToRoute('inertia.broker-hub', ['path' => '/', 'embed' => 'salesforce']);
    }

    private function signPayload(string $payload)
    {
        $secret = config('services.salesforce_ultimo.canvas_secret');

        return base64_encode(
            hash_hmac('sha256', $payload, $secret, true)
        );
    }

    private function signedContext(array $payload): string
    {
        $payload = base64_encode(json_encode($payload));
        $signature = $this->signPayload($payload);

        return "{$signature}.{$payload}";
    }

    private function canvasPayload($payload): array
    {
        return ['context' => ['environment' => ['parameters' => $payload]]];
    }

    private function withSalesforceSecret(?string $secret = null): self
    {
        config()->set('services.salesforce_ultimo.canvas_secret', $secret);

        return $this;
    }
}
