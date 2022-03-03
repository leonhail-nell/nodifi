<?php

namespace Tests\Feature;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Models\Application\Application;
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
                'signed_request' => 'theSignatureIsMadeUpAndTheContextDoesntMatter',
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
                'context.environment.parameters.nodifiUserData',
                'context.environment.parameters.nodifiUserData.nodifiUsername',
                'context.environment.parameters.nodifiUserData.active',
                'context.environment.parameters.opportunityData.Nodifi_Application_GUID__c',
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
                        'nodifiUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => ($user = FactoryHelpers::factory('users')->state('active')->create())->username,
                            'active' => true,
                        ],
                        'opportunityData' => [
                            'Nodifi_Application_GUID__c' => FactoryHelpers::factory('applications')->create()->guid,
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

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
                        'nodifiUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => FactoryHelpers::factory('users')->state('inactive')->create()->username,
                            'active' => true,
                        ],
                        'opportunityData' => [
                            'Nodifi_Application_GUID__c' => FactoryHelpers::factory('applications')->create()->guid,
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('context.environment.parameters.nodifiUserData.nodifiUsername');
    }

    /** @test */
    public function it_only_authorises_an_active_user_flagged_by_salesforce()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodifiUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => FactoryHelpers::factory('users')->state('active')->create()->username,
                            'active' => false,
                        ],
                        'opportunityData' => [
                            'Nodifi_Application_GUID__c' => FactoryHelpers::factory('applications')->create()->guid,
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('context.environment.parameters.nodifiUserData.active');
    }

    /** @test */
    public function it_requires_a_valid_opportunity_guid()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodifiUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => FactoryHelpers::factory('users')->state('active')->create()->username,
                            'active' => true,
                        ],
                        'opportunityData' => [
                            'Nodifi_Application_GUID__c' => 'this is not a guid',
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('context.environment.parameters.opportunityData.Nodifi_Application_GUID__c');
    }

    /** @test */
    public function it_disallows_access_to_an_application_if_the_request_user_does_not_have_permission_to_it()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $this->createClient(null, true);

        /** @var \App\User $user */
        $owner = FactoryHelpers::factory('users')->states('active', 'registered')->create();

        /** @var \App\User $abuser */
        $abuser = FactoryHelpers::factory('users')->states('active', 'registered')->create();

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();
        $application->owner()->associate($owner)->save();

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodifiUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => $abuser->username,
                            'active' => true,
                        ],
                        'opportunityData' => [
                            'Nodifi_Application_GUID__c' => $application->guid,
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertForbidden();
    }

    /** @test */
    public function it_creates_an_application_record_if_a_non_existent_guid_is_provided()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $this->createClient(null, true);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodifiUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => ($user = FactoryHelpers::factory('users')->state('active')->create())->username,
                            'active' => true,
                        ],
                        'opportunityData' => [
                            'Nodifi_Application_GUID__c' => ($guid = (string) Str::uuid()),
                            'Id' => Str::random(20),
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

        $this->assertSame(1, $user->tokens()->count());
        $this->assertTrue(Resources::getModel('applications')::where('guid', $guid)->exists());

        tap(Resources::getModel('applications')->firstWhere('guid', $guid), function (Application $application) use ($user) {
            $this->assertTrue($application->owner->is($user));
            $this->assertTrue($application->users()->where('user_id', $user->id)->exists());
            $this->assertTrue($application->has('calculation')->exists());
            $this->assertTrue($application->whereHas('loan', function ($query) {
                $query->where('loan_type', 'Asset Finance');
            })->exists());
        });
    }

    /** @test */
    public function it_sets_the_primary_applicant_details_if_present()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $this->createClient(null, true);

        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => FactoryHelpers::factory('users')->state('active')->create()->username,
            'active' => 'true',
            'guid' => ($guid = (string) Str::uuid()),
            'opportunityId' => Str::random(20),
            'firstName' => 'Michael',
            'lastName' => 'Dyrynda',
            'mobilePhone' => '0498765432',
            'email' => 'michael.dyrynda@nodifi.com.au',
        ]);

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

        tap(Resources::getModel('applications')->firstWhere('guid', $guid), function (Application $application) {
            $this->assertTrue(
                $application
                    ->whereHas('people', fn ($query) => $query->primaryApplicant()->where([
                        'first_name' => 'Michael',
                        'last_name' => 'Dyrynda',
                        'mobile_phone' => '0498765432',
                        'email' => 'michael.dyrynda@nodifi.com.au',
                    ]))->exists()
            );
        });
    }

    /** @test */
    public function it_sets_the_salesforce_opportunity_id_if_present()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $this->createClient(null, true);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => ($user = FactoryHelpers::factory('users')->state('active')->create())->username,
                            'active' => true,
                        ],
                        'oppData' => [
                            'guid' => ($guid = (string) Str::uuid()),
                            'oppId' => 'thisistheoppid',
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

        $this->assertSame(1, $user->tokens()->count());
        $this->assertTrue(Resources::getModel('applications')::where('guid', $guid)->exists());
        $this->assertTrue(Resources::getModel('applications')::whereHas('sub', function ($query) {
            $query->where('sf_opportunity', 'thisistheoppid');
        })->exists());
    }

    /** @test */
    public function it_does_not_override_the_opportunity_id_if_it_is_already_set()
    {
        Config::set(['salesforce.canvas.consumer_secret' => 'super-secret']);

        $this->createClient(null, true);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();
        $application->sub()->create([
            'sf_opportunity' => 'alreadyset',
        ]);

        $payload = [
            'context' => [
                'environment' => [
                    'parameters' => [
                        'nodUserData' => [
                            'tenant' => 'some tenant',
                            'nodifiUsername' => ($user = FactoryHelpers::factory('users')->state('active')->create())->username,
                            'active' => true,
                        ],
                        'oppData' => [
                            'guid' => $application->guid,
                            'oppId' => 'thisistheoppid',
                        ],
                    ],
                ],
            ],
        ];

        $this
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

        $this->assertSame(1, $user->tokens()->count());
        $this->assertTrue(Resources::getModel('applications')::where('guid', $application->guid)->exists());
        $this->assertTrue(Resources::getModel('applications')::whereHas('sub', function ($query) {
            $query->where('sf_opportunity', 'alreadyset');
        })->exists());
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
