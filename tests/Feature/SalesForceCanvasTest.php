<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Occupancy;
use App\Nodifi\Encryption\Encrypter;
use App\Tenant;
use App\User;
use Database\Seeders\Tests\TestingSeeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
)->group('ExcludeParallel', 'Slow', 'SalesforceCanvas');

beforeEach(function () {
    Bus::fake([
        CreateFoldersForApplication::class,
    ]);
});

it('requires the consumer secret to be set', function () {
    $payload = $this->payload('salesforce-canvas-context', [
        'organisation' => 'the-organisation',
    ]);

    $this
        ->postJson(route('authorise-salesforce-canvas'), [
            'signed_request' => 'signature.'.base64_encode(json_encode($payload)),
        ])
        ->assertStatus(500);
});

it('requires the signed request be present in the payload', function () {
    withSalesforceSecret('super-secret')
        ->postJson(route('authorise-salesforce-canvas'), [
            'signed_request' => '',
        ])
        ->assertStatus(401);
});

it('does not authorise an invalid signed request', function () {
    $payload = base64_encode(json_encode($this->payload('salesforce-canvas-context', [
        'organisation' => 'the-organisation',
    ])));

    withSalesforceSecret('super-secret', 'the-organisation')
        ->postJson(route('authorise-salesforce-canvas'), [
            'signed_request' => "theSignatureIsMadeUpAndTheContextDoesntMatter.{$payload}",
        ])
        ->assertStatus(401);
});

it('requires a valid request context', function () {
    withSalesforceSecret('super-secret')
        ->post(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext([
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
});

it('authorises a validly signed request', function () {
    $this->createClient(null, true);

    $payload = $this->payload('salesforce-canvas-context', [
        'tenant' => 'some tenant',
        'username' => ($user = User::factory()->active()->grouped()->create())->username,
        'guid' => ($application = Application::factory()->create())->guid,
        'active' => 'true',
    ]);

    withSalesforceSecret('super-secret')
        ->postJson(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
        ]))
        ->tap(function (TestResponse $response) use ($application) {
            $queryString = parse_url($response->headers->get('Location'), PHP_URL_QUERY);
            parse_str($queryString, $query);

            $this->assertEquals($application->guid, $query['guid']);
            $this->assertEquals($application->group->slug, $query['group']);
        })
        ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

    $this->assertSame(1, $user->tokens()->count());
});

it('redirects to enablement pages when specified', function () {
    $this->createClient(null, true);

    $payload = $this->payload('salesforce-canvas-context', [
        'tenant' => 'some tenant',
        'username' => ($user = User::factory()->active()->grouped()->create())->username,
        'guid' => ($application = Application::factory()->create())->guid,
        'active' => 'true',
        'enablement' => true,
    ]);

    withSalesforceSecret('super-secret')
        ->postJson(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
        ]))
        ->assertRedirectToRoute('inertia.applications.v2.show', ['application' => $application, 'embed' => 'salesforce', '/loan-details']);

    $this->assertAuthenticatedAs($user);
});

it('only authorises an active user', function () {
    $payload = $this->payload('salesforce-canvas-context', [
        'tenant' => 'some tenant',
        'username' => User::factory()->inactive()->create()->username,
        'guid' => Application::factory()->create()->guid,
        'active' => 'true',
    ]);

    withSalesforceSecret('super-secret')
        ->post(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
        ]))
        ->assertSessionHasErrors('nodifiUserData.nodifiUsername');
});

it('only authorises an active user flagged by salesforce', function () {
    $payload = $this->payload('salesforce-canvas-context', [
        'tenant' => 'some tenant',
        'username' => User::factory()->inactive()->create()->username,
        'guid' => Application::factory()->create()->guid,
        'active' => 'false',
    ]);

    withSalesforceSecret('super-secret')
        ->post(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
        ]))
        ->assertSessionHasErrors('nodifiUserData.active');
});

it('requires a valid opportunity guid', function () {
    $payload = $this->payload('salesforce-canvas-context', [
        'tenant' => 'some tenant',
        'username' => User::factory()->inactive()->create()->username,
        'guid' => 'this is not a guid',
        'active' => 'true',
    ]);

    withSalesforceSecret('super-secret')
        ->post(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
        ]))
        ->assertSessionHasErrors('opportunityData.Nodifi_Application_GUID__c');
});

it('disallows access to an application if the request user does not have permission to it', function () {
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

    withSalesforceSecret('super-secret')
        ->postJson(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
        ]))
        ->assertForbidden();
});

it('creates an application record if a non existent guid is provided', function () {
    $this->createClient(null, true);

    $payload = $this->payload('salesforce-canvas-context', [
        'tenant' => 'some tenant',
        'username' => ($user = User::factory()->active()->create())->username,
        'guid' => ($guid = (string) Str::uuid()),
        'opportunityId' => Str::random(20),
        'active' => 'true',
    ]);

    $user->groups()->save(Group::factory()->canOwnApplications()->make());

    withSalesforceSecret('super-secret')
        ->postJson(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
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
});

it('sets the primary applicant details if present', function () {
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

    withSalesforceSecret('super-secret')
        ->postJson(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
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
});

it('sets the current address if present', function () {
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

    withSalesforceSecret('super-secret')
        ->postJson(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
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
});

it('sets the salesforce opportunity id if present', function () {
    $this->createClient(null, true);

    $payload = $this->payload('salesforce-canvas-context', [
        'tenant' => 'some tenant',
        'username' => ($user = User::factory()->active()->create())->username,
        'guid' => ($guid = (string) Str::uuid()),
        'opportunityId' => 'thisistheoppid',
        'active' => 'true',
    ]);

    withSalesforceSecret('super-secret')
        ->postJson(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
        ]))
        ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

    $this->assertSame(1, $user->tokens()->count());
    $this->assertTrue(Application::where('guid', $guid)->exists());
    $this->assertTrue(Application::whereHas('assisterSubmissions', function ($query) {
        $query->active()->whereJsonContains('external_data->sf-opportunity', 'thisistheoppid');
    })->exists());
});

it('does not override the opportunity id if it is already set', function () {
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

    withSalesforceSecret('super-secret')
        ->postJson(route('authorise-salesforce-canvas', [
            'signed_request' => signedContext($payload),
        ]))
        ->assertRedirectContains(getNodifiCloudUrl('/login/salesforce/redirect', ['access_token' => '']));

    $this->assertSame(1, $user->tokens()->count());
    $this->assertTrue(Application::where('guid', $application->guid)->exists());
    $this->assertTrue(Application::whereHas('assisterSubmissions', function ($query) {
        $query->active()->whereJsonContains('external_data->sf-opportunity', 'alreadyset');
    })->exists());
});

/** @group Slow */
it('resolves the correct redirect target for the experience salesforce organisation', function () {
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

        withSalesforceSecret('super-secret', $organisation)
            ->postJson(route('authorise-salesforce-canvas', [
                'signed_request' => signedContext($payload, $organisation),
            ]))
            ->assertRedirectContains('&target=my-app');
    });
});

/**
 * @group Slow
 *
 * @dataProvider mainSalesforceOrganisationProvider
 */
it('resolves the correct redirect target for the main salesforce organisation', function (
    string $subdomain,
    string $target,
) {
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

        withSalesforceSecret('super-secret', $organisation)
            ->postJson(route('authorise-salesforce-canvas', [
                'signed_request' => signedContext($payload, $organisation),
            ]))
            ->assertRedirectContains("&target={$target}");

        DB::rollBack();
    });

    $tenant->delete();
})->with(function () {
    yield 'Online Loans' => ['onlineloans', 'snapshot'];

    yield 'Nodifi' => ['nodifi', 'snapshot'];

    yield 'Plan' => ['plan', 'snapshot'];

    yield 'Anything' => ['anything', 'snapshot'];
});

function signPayload(string $payload, ?string $organisation = 'organisation-id')
{
    $secret = App::make(Encrypter::class)->decrypt(
        Arr::get(tenant(), "salesforce.canvas.secret.{$organisation}")
    );

    return base64_encode(
        hash_hmac('sha256', $payload, $secret, true)
    );
}

function signedContext($payload, ?string $organisation = 'organisation-id')
{
    $payload = base64_encode(json_encode($payload));
    $signature = signPayload($payload, $organisation);

    return "{$signature}.{$payload}";
}

function withSalesforceSecret(?string $secret = null, ?string $organisation = 'organisation-id')
{
    tenant()->update(Arr::undot([
        "salesforce.canvas.secret.{$organisation}" => $secret ? App::make(Encrypter::class)->encrypt($secret) : null,
    ]));

    return test();
}
