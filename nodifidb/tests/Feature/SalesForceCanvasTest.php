<?php

namespace Tests\Feature;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Tests\TenantedTestCase;

class SalesForceCanvasTest extends TenantedTestCase
{
    /** @test */
    public function it_requires_the_consumer_secret_to_be_set()
    {
        Config::set(['services.salesforce.canvas.consumer_secret' => '']);

        $this
            ->post(route('authorise-salesforce-canvas'))
            ->assertStatus(500);
    }

    /** @test */
    public function it_requires_the_signed_request_be_present_in_the_payload()
    {
        Config::set(['services.salesforce.canvas.consumer_secret' => 'some-secret']);

        $this
            ->post(route('authorise-salesforce-canvas'), [
                'signed_request' => '',
            ])
            ->assertStatus(401);
    }

    /** @test */
    public function it_does_not_authorise_an_invalid_signed_request()
    {
        Config::set(['services.salesforce.canvas.consumer_secret' => 'really-secret']);

        $payload = base64_encode(json_encode(['some-secret' => 'context']));

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => "definitelyNotTheSignature.{$payload}",
            ]))
            ->assertStatus(401);
    }

    /** @test */
    public function it_requires_a_valid_request_context()
    {
        Config::set(['services.salesforce.canvas.consumer_secret' => 'super-secret']);

        $payload = ['some-secret' => 'context'];
        $context = vsprintf('%s.%s', $this->signedContext($payload));

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $context,
            ]))
            ->assertSessionHasErrors([
                'context',
                'context.environment.parameters.nodUserData',
                'context.environment.parameters.nodUserData.active',
                'context.environment.parameters.oppData.guid',
            ]);
    }

    /** @test */
    public function it_authorised_a_validly_signed_request()
    {
        Config::set(['services.salesforce.canvas.consumer_secret' => 'super-secret']);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodUserData' => [
                            'tenant' => 'some tenant',
                            'nodUserId' => factory(Resources::getClass('users'))->state('active')->create()->id,
                            'active' => true,
                        ],
                        'oppData' => [
                            'guid' => factory(Resources::getClass('applications'))->create()->guid,
                        ],
                    ],
                ],
            ],
        ];
        $context = vsprintf('%s.%s', $this->signedContext($payload));

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $context,
            ]))
            ->assertRedirectContains(getNodifiCloudUrl().'/login/salesforce/redirect?access_token=');
    }

    /** @test */
    public function it_only_authorises_an_active_user()
    {
        Config::set(['services.salesforce.canvas.consumer_secret' => 'super-secret']);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodUserData' => [
                            'tenant' => 'some tenant',
                            'nodUserId' => factory(Resources::getClass('users'))->state('inactive')->create()->id,
                            'active' => true,
                        ],
                        'oppData' => [
                            'guid' => factory(Resources::getClass('applications'))->create()->guid,
                        ],
                    ],
                ],
            ],
        ];
        $context = vsprintf('%s.%s', $this->signedContext($payload));

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $context,
            ]))
            ->assertSessionHasErrors('context.environment.parameters.nodUserData.nodUserId');
    }

    /** @test */
    public function it_only_authorises_a_valid_application()
    {
        Config::set(['services.salesforce.canvas.consumer_secret' => 'super-secret']);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodUserData' => [
                            'tenant' => 'some tenant',
                            'nodUserId' => factory(Resources::getClass('users'))->state('inactive')->create()->id,
                            'active' => true,
                        ],
                        'oppData' => [
                            'guid' => Str::uuid(),
                        ],
                    ],
                ],
            ],
        ];
        $context = vsprintf('%s.%s', $this->signedContext($payload));

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $context,
            ]))
            ->assertSessionHasErrors('context.environment.parameters.oppData.guid');
    }

    private function signPayload(string $payload)
    {
        return base64_encode(
            hash_hmac('sha256', $payload, Config::get('services.salesforce.canvas.consumer_secret'), true)
        );
    }

    private function signedContext($payload): array
    {
        $payload = base64_encode(json_encode($payload));
        $signature = $this->signPayload($payload);

        return [$signature, $payload];
    }
}
