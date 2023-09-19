<?php

namespace Tests\Feature;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Occupancy;
use App\Nodifi\Encryption\Encrypter;
use App\Tenant;
use App\User;
use Database\Seeders\Tests\TestingSeeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

/**
 * @group ExcludeParallel
 * @group Slow
 * @group SalesforceCanvas
 */
class SalesForceCanvasTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_requires_the_consumer_secret_to_be_set(): void
    {
        $payload = $this->payload('salesforce-canvas-context', [
            'organisation' => 'the-organisation',
        ]);

        $this
            ->postJson(route('authorise-salesforce-canvas'), [
                'signed_request' => 'signature.'.base64_encode(json_encode($payload)),
            ])
            ->assertStatus(500);
    }

    /** @test */
    public function it_requires_the_signed_request_be_present_in_the_payload(): void
    {
        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('authorise-salesforce-canvas'), [
                'signed_request' => '',
            ])
            ->assertStatus(401);
    }

    /** @test */
    public function it_does_not_authorise_an_invalid_signed_request(): void
    {
        $payload = base64_encode(json_encode($this->payload('salesforce-canvas-context', [
            'organisation' => 'the-organisation',
        ])));

        $this
            ->withSalesforceSecret('super-secret', 'the-organisation')
            ->postJson(route('authorise-salesforce-canvas'), [
                'signed_request' => "theSignatureIsMadeUpAndTheContextDoesntMatter.{$payload}",
            ])
            ->assertStatus(401);
    }

    /** @test */
    public function it_requires_a_valid_request_context(): void
    {
        $this
            ->withSalesforceSecret('super-secret')
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext([
                    'context' => [
                        'environment' => [
                            'parameters' => [
                                'nodifiUserData' => [
                                    'organisationId' => 'organisation-id',
                                ],
                            ],
                        ],
                    ],
                ]),
            ]))
            ->assertSessionHasErrors([
                'nodifiUserData.nodifiUsername',
                'nodifiUserData.active',
                'opportunityData.Nodifi_Application_GUID__c',
            ]);
    }

    /** @test */
    public function it_authorises_a_validly_signed_request(): void
    {
        $this->createClient(null, true);

        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => ($user = User::factory()->active()->grouped()->create())->username,
            'guid' => ($application = Application::factory()->create())->guid,
            'active' => 'true',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->tap(function (TestResponse $response) use ($application) {
                $queryString = parse_url($response->headers->get('Location'), PHP_URL_QUERY);
                parse_str($queryString, $query);

                $this->assertEquals($application->guid, $query['guid']);
                $this->assertEquals($application->group->slug, $query['group']);
            })
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

        $this->assertSame(1, $user->tokens()->count());
    }

    /** @test */
    public function it_redirects_to_enablement_pages_when_specified(): void
    {
        $this->createClient(null, true);

        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => ($user = User::factory()->active()->grouped()->create())->username,
            'guid' => ($application = Application::factory()->create())->guid,
            'active' => 'true',
            'enablement' => true,
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectToRoute('inertia.applications.show', ['application' => $application, 'embed' => 'salesforce']);

        $this->assertAuthenticatedAs($user);

    }

    /** @test */
    public function it_only_authorises_an_active_user(): void
    {
        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => User::factory()->inactive()->create()->username,
            'guid' => Application::factory()->create()->guid,
            'active' => 'true',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('nodifiUserData.nodifiUsername');
    }

    /** @test */
    public function it_only_authorises_an_active_user_flagged_by_salesforce(): void
    {
        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => User::factory()->inactive()->create()->username,
            'guid' => Application::factory()->create()->guid,
            'active' => 'false',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('nodifiUserData.active');
    }

    /** @test */
    public function it_requires_a_valid_opportunity_guid(): void
    {
        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => User::factory()->inactive()->create()->username,
            'guid' => 'this is not a guid',
            'active' => 'true',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->post(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertSessionHasErrors('opportunityData.Nodifi_Application_GUID__c');
    }

    /** @test */
    public function it_disallows_access_to_an_application_if_the_request_user_does_not_have_permission_to_it(): void
    {
        $this->createClient(null, true);

        /** @var \App\User $user */
        $owner = User::factory()->active()->registered()->create();

        /** @var \App\User $abuser */
        $abuser = User::factory()->active()->registered()->create();

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->create();
        $application->owner()->associate($owner)->save();

        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => $abuser->username,
            'guid' => $application->guid,
            'active' => 'true',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertForbidden();
    }

    /** @test */
    public function it_creates_an_application_record_if_a_non_existent_guid_is_provided(): void
    {
        $this->createClient(null, true);

        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => ($user = User::factory()->active()->create())->username,
            'guid' => ($guid = (string) Str::uuid()),
            'opportunityId' => Str::random(20),
            'active' => 'true',
        ]);

        $user->groups()->save(Group::factory()->canOwnApplications()->make());

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

        $this->assertSame(1, $user->tokens()->count());
        $this->assertTrue(Application::where('guid', $guid)->exists());

        tap(Application::with('owner', 'group')->firstWhere('guid', $guid), function (Application $application) use ($user) {
            $this->assertTrue($application->owner->is($user));
            $this->assertTrue($application->group->is($user->groups->first()));
            $this->assertTrue($application->users()->where('user_id', $user->id)->exists());
            $this->assertTrue($application->has('calculation')->exists());
            $this->assertTrue($application->whereHas('loan', function ($query) {
                $query->where('loan_type', 'Asset Finance');
            })->exists());
        });
    }

    /** @test */
    public function it_sets_the_primary_applicant_details_if_present(): void
    {
        $this->createClient(null, true);

        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => User::factory()->active()->create()->username,
            'active' => 'true',
            'guid' => ($guid = (string) Str::uuid()),
            'opportunityId' => Str::random(20),
            'firstName' => 'Michael',
            'lastName' => 'Dyrynda',
            'mobilePhone' => '0498765432',
            'email' => 'michael.dyrynda@nodifi.com.au',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

        tap(Application::firstWhere('guid', $guid), function (Application $application) {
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
    public function it_sets_the_current_address_if_present(): void
    {
        $this->createClient(null, true);

        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => User::factory()->active()->create()->username,
            'active' => 'true',
            'guid' => ($guid = (string) Str::uuid()),
            'opportunityId' => Str::random(20),
            'mailingStreet' => 'Marion Road',
            'mailingCity' => 'Netley',
            'mailingState' => 'South Australia',
            'mailingPostalCode' => '5037',
            'mailingCountry' => 'Australia',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

        /** @var \App\Models\Application\Application $application */
        $application = Application::with([
            'occupancies' => function ($query) {
                $query->current()->with('address');
            },
        ])->firstWhere('guid', $guid);

        $this->assertNotEmpty($application->occupancies);

        tap($application->occupancies->first(), function (Occupancy $occupancy) {
            $this->assertNotNull($occupancy);

            $this->assertEquals('Marion Road', $occupancy->address->street_name);
            $this->assertEquals('Netley', $occupancy->address->suburb);
            $this->assertEquals('5037', $occupancy->address->postcode);
            $this->assertEquals('South Australia', $occupancy->address->state);
            $this->assertEquals('Australia', $occupancy->address->country);
        });
    }

    /** @test */
    public function it_sets_the_salesforce_opportunity_id_if_present(): void
    {
        $this->createClient(null, true);

        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => ($user = User::factory()->active()->create())->username,
            'guid' => ($guid = (string) Str::uuid()),
            'opportunityId' => 'thisistheoppid',
            'active' => 'true',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

        $this->assertSame(1, $user->tokens()->count());
        $this->assertTrue(Application::where('guid', $guid)->exists());
        $this->assertTrue(Application::whereHas('assisterSubmissions', function ($query) {
            $query->active()->whereJsonContains('external_data->sf-opportunity', 'thisistheoppid');
        })->exists());
    }

    /** @test */
    public function it_does_not_override_the_opportunity_id_if_it_is_already_set(): void
    {
        $this->createClient(null, true);

        /** @var \App\Models\Application\Application $application */
        $application = Application::factory()->withSetOpportunityIdActiveAssisterSubmissions()->create();

        $payload = $this->payload('salesforce-canvas-context', [
            'tenant' => 'some tenant',
            'username' => ($user = User::factory()->active()->create())->username,
            'guid' => $application->guid,
            'opportunityId' => 'thisistheoppid',
            'active' => 'true',
        ]);

        $this
            ->withSalesforceSecret('super-secret')
            ->postJson(route('authorise-salesforce-canvas', [
                'signed_request' => $this->signedContext($payload),
            ]))
            ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

        $this->assertSame(1, $user->tokens()->count());
        $this->assertTrue(Application::where('guid', $application->guid)->exists());
        $this->assertTrue(Application::whereHas('assisterSubmissions', function ($query) {
            $query->active()->whereJsonContains('external_data->sf-opportunity', 'alreadyset');
        })->exists());
    }

    /**
     * @test
     *
     * @group Slow
     */
    public function it_resolves_the_correct_redirect_target_for_the_experience_salesforce_organisation(): void
    {
        config([
            'salesforce.organisations.psp' => $organisation = Str::random(),
        ]);

        $tenant = $this->createTenant(['id' => 'nodifi_experience'], 'nodifi.experience.test', createDatabase: true);

        $tenant->run(function (Tenant $tenant) use ($organisation) {
            URL::forceRootUrl('http://nodifi.experience.test');

            $this->createClient(null, true);

            $this->prepareTenantDatabase($tenant);

            $payload = $this->payload('salesforce-canvas-context', [
                'organisation' => $organisation,
                'tenant' => $tenant->name,
                'username' => User::factory()->active()->grouped()->create()->username,
                'guid' => Application::factory()->create()->guid,
                'active' => 'true',
            ]);

            $this
                ->withSalesforceSecret('super-secret', $organisation)
                ->postJson(route('authorise-salesforce-canvas', [
                    'signed_request' => $this->signedContext($payload, $organisation),
                ]))
                ->assertRedirectContains('&target=my-app');
        });
    }

    /**
     * @test
     *
     * @group Slow
     *
     * @dataProvider mainSalesforceOrganisationProvider
     */
    public function it_resolves_the_correct_redirect_target_for_the_main_salesforce_organisation(
        string $subdomain,
        string $target
    ): void {
        config([
            'salesforce.organisations.levin' => $organisation = Str::random(),
        ]);

        $tenant = $this->createTenant([
            'id' => "{$subdomain}_experience",
        ], "{$subdomain}.experience.test", createDatabase: true);

        $tenant->run(function (Tenant $tenant) use ($organisation, $target, $subdomain) {
            URL::forceRootUrl("http://{$subdomain}.experience.test");

            $this->seed(TestingSeeder::class);

            $this->createClient(null, true);

            $this->prepareTenantDatabase($tenant);

            DB::beginTransaction();

            $payload = $this->payload('salesforce-canvas-context', [
                'organisation' => $organisation,
                'tenant' => $tenant->name,
                'username' => User::factory()->active()->grouped()->create()->username,
                'guid' => Application::factory()->create()->guid,
                'active' => 'true',
            ]);

            $this
                ->withSalesforceSecret('super-secret', $organisation)
                ->postJson(route('authorise-salesforce-canvas', [
                    'signed_request' => $this->signedContext($payload, $organisation),
                ]))
                ->assertRedirectContains("&target={$target}");

            DB::rollBack();
        });

        $tenant->delete();
    }

    public function mainSalesforceOrganisationProvider(): iterable
    {
        yield 'Online Loans' => ['onlineloans', 'snapshot'];
        yield 'Nodifi' => ['nodifi', 'snapshot'];
        yield 'Plan' => ['plan', 'snapshot'];
        yield 'Anything' => ['anything', 'snapshot'];
    }

    private function signPayload(string $payload, ?string $organisation = 'organisation-id')
    {
        $secret = App::make(Encrypter::class)->decrypt(
            Arr::get(tenant(), "salesforce.canvas.secret.{$organisation}")
        );

        return base64_encode(
            hash_hmac('sha256', $payload, $secret, true)
        );
    }

    private function signedContext($payload, ?string $organisation = 'organisation-id'): string
    {
        $payload = base64_encode(json_encode($payload));
        $signature = $this->signPayload($payload, $organisation);

        return "{$signature}.{$payload}";
    }

    private function withSalesforceSecret(?string $secret = null, ?string $organisation = 'organisation-id'): self
    {
        tenant()->update(Arr::undot([
            "salesforce.canvas.secret.{$organisation}" => $secret ? App::make(Encrypter::class)->encrypt($secret) : null,
        ]));

        return $this;
    }
}
