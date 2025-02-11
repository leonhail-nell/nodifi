<?php

namespace Tests\Feature;

use App\Models\Application\Application;
use App\User;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

#[Group('ExcludeParallel')]
#[Group('Slow')]
#[Group('SalesforceCanvas')]
class SalesforceNodifiCrmCanvasTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    #[Test]
    public function it_requires_the_consumer_secret_to_be_set(): void
    {
        $payload = $this->canvasPayload([]);

        $this
            ->postJson(route('salesforce.canvas.application'), [
                'signed_request' => 'signature.'.base64_encode(json_encode($payload)),
            ])
            ->assertStatus(500);
    }

    #[Test]
    public function it_requires_the_signed_request_be_present_in_the_payload(): void
    {
        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('salesforce.canvas.application'), [
                'signed_request' => '',
            ])
            ->assertStatus(401);
    }

    #[Test]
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

    #[Test]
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

    #[Test]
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

    #[Test]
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

    #[Test]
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

    #[Test]
    public function it_loads_tools(): void
    {
        $this->withoutExceptionHandling();

        $payload = $this->canvasPayload([
            'user_id' => User::factory()->active()->grouped()->create()->id,
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('salesforce.canvas.tool', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectToRoute('inertia.tools', ['embed' => 'salesforce']);
    }

    #[Test]
    public function it_loads_any_route(): void
    {
        $payload = $this->canvasPayload([
            'user_id' => User::factory()->active()->grouped()->create()->id,
            'url' => 'some-url-goes-here',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('salesforce.canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirect('some-url-goes-here?embed=salesforce');
    }

    #[Test]
    public function it_requires_a_url_to_redirect_to(): void
    {
        $payload = $this->canvasPayload([
            'user_id' => User::factory()->active()->grouped()->create()->id,
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('salesforce.canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertUnprocessable()
            ->assertValidationFields('url');
    }

    #[Test]
    public function it_appends_query_paramaters_to_provided_redirect_url(): void
    {
        $payload = $this->canvasPayload([
            'user_id' => User::factory()->active()->grouped()->create()->id,
            'url' => 'some-url-goes-here?passed_parameter=yes',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('salesforce.canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirect('some-url-goes-here?passed_parameter=yes&embed=salesforce');
    }

    private function signPayload(string $payload)
    {
        $secret = config('services.salesforce_nodificrm.canvas_secret');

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
        config()->set('services.salesforce_nodificrm.canvas_secret', $secret);

        return $this;
    }
}
