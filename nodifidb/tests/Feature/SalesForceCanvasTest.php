<?php

namespace Tests\Feature;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class SalesForceCanvasTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_requires_the_consumer_secret_to_be_set()
    {
        Config::set(['salesforce.canvas.consumer_secret' => '']);

        $this
            ->post(route('authorise-salesforce-canvas'))
            ->assertStatus(500);
    }

    /** @test */
    public function it_requires_the_signed_request_be_present_in_the_payload()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'some-secret']);

        $this
            ->post(route('authorise-salesforce-canvas'), [
                'signed_request' => '',
            ])
            ->assertStatus(401);
    }

    /** @test */
    public function it_does_not_authorise_an_invalid_signed_request()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'really-secret']);

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => 'notASignatureAndTheContextIsInvalid',
            ]))
            ->assertStatus(400);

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
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext(['some-secret' => 'context']),
            ]))
            ->assertSessionHasErrors([
                'context',
                'context.environment.parameters.nodUserData',
                'context.environment.parameters.nodUserData.nodifiUsername',
                'context.environment.parameters.nodUserData.active',
                'context.environment.parameters.oppData.guid',
            ]);
    }

    /** @test */
    public function it_authorises_a_validly_signed_request()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $this->createClient(null, true);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => ($user = factory(Resources::getClass('users'))->state('active')->create())->username,
                            'active' => true,
                        ],
                        'oppData' => [
                            'guid' => factory(Resources::getClass('applications'))->create()->guid,
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl().'/login/salesforce/redirect?access_token=');

        $this->assertSame(1, $user->tokens()->count());
    }

    /** @test */
    public function it_only_authorises_an_active_user()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => factory(Resources::getClass('users'))->state('inactive')->create()->username,
                            'active' => true,
                        ],
                        'oppData' => [
                            'guid' => factory(Resources::getClass('applications'))->create()->guid,
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('context.environment.parameters.nodUserData.nodifiUsername');
    }

    /** @test */
    public function it_only_authorises_an_active_user_flagged_by_salesforce()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => factory(Resources::getClass('users'))->state('active')->create()->username,
                            'active' => false,
                        ],
                        'oppData' => [
                            'guid' => factory(Resources::getClass('applications'))->create()->guid,
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('context.environment.parameters.nodUserData.active');
    }

    /** @test */
    public function it_only_authorises_a_valid_application()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => factory(Resources::getClass('users'))->state('active')->create()->username,
                            'active' => true,
                        ],
                        'oppData' => [
                            'guid' => Str::uuid(),
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('context.environment.parameters.oppData.guid');
    }

    private function signPayload(string $payload)
    {
        return base64_encode(
            hash_hmac('sha256', $payload, Config::get('salesforce.canvas.consumer_secret'), true)
        );
    }

    private function signedContext($payload): string
    {
        $payload = base64_encode(json_encode($payload));
        $signature = $this->signPayload($payload);

        return "{$signature}.{$payload}";
    }
}
