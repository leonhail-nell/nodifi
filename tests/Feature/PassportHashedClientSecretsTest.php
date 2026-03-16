<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\RequestHeader;
use App\Models\Application\Group;
use App\Models\Passport\Client;
use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\ClientRepository;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class, AuthenticatesApiUsers::class);

/*
|--------------------------------------------------------------------------
| Migration Path: v12 Client Credentials Continue to Work in v13
|--------------------------------------------------------------------------
|
| Existing clients created under Passport v12 with integer-style IDs and
| bcrypt-hashed secrets must continue to authenticate and receive scoped
| tokens in Passport v13 without any credential reissuance.
|
*/

it('authenticates a v12 client credentials client with a hashed secret and preserves scopes', function () {
    $plaintextSecret = 'v12-plaintext-secret-that-was-hashed-by-passport-hash';

    // Simulate a Passport v12 client: integer-style ID stored as string,
    // bcrypt-hashed secret, client_credentials grant.
    $client = Client::forceCreate([
        'id' => '99999',
        'name' => 'Legacy v12 Client',
        'secret' => Hash::make($plaintextSecret),
        'redirect' => '',
        'personal_access_client' => false,
        'password_client' => false,
        'revoked' => false,
    ]);

    // Request a token using the plaintext secret (as the real integration would).
    $response = postJson(route('passport.token'), [
        'client_id' => $client->id,
        'client_secret' => $plaintextSecret,
        'grant_type' => 'client_credentials',
        'scope' => Scope::SubmitLeads->value,
    ])
        ->assertOk()
        ->assertJsonStructure(['access_token', 'token_type', 'expires_in'])
        ->assertJson(fn (AssertableJson $json) => $json->has('access_token')->etc());

    // Verify the token works on the scoped leads endpoint.
    Queue::fake();

    $group = Group::factory()->hasAttached($client)->create();
    $user = User::factory()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->b2b()
        ->active()
        ->create();

    postJson(
        uri: route('api.v2.client.leads.create'),
        data: [
            'first_name' => 'Migration',
            'last_name' => 'Test',
            'email' => 'migration.test@example.com',
            'mobile' => '0400000000',
            'postcode' => '2000',
            'amount' => 25000,
        ],
        headers: [
            'Authorization' => 'Bearer '.$response->json('access_token'),
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ],
    )->assertSuccessful();
});

/*
|--------------------------------------------------------------------------
| Client Credentials Grant: Token Issuance with Scopes
|--------------------------------------------------------------------------
|
| A new client credentials client (with auto-hashed secret) must be able
| to obtain a token with the requested scopes and use it on protected
| endpoints without any additional configuration.
|
*/

it('issues a client credentials token with correct scopes using hashed secrets', function () {
    Queue::fake();

    /** @var Client $client */
    $client = app(ClientRepository::class)->createClientCredentialsGrantClient('Hashed Secret Client');

    $response = postJson(route('passport.token'), [
        'client_id' => $client->getKey(),
        'client_secret' => $client->plainSecret,
        'grant_type' => 'client_credentials',
        'scope' => Scope::SubmitLeads->value,
    ])
        ->assertOk()
        ->assertJsonStructure(['access_token', 'token_type', 'expires_in'])
        ->assertJson(fn (AssertableJson $json) => $json->has('access_token')->etc());

    $group = Group::factory()->hasAttached($client)->create();
    $user = User::factory()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->b2b()
        ->active()
        ->create();

    postJson(
        uri: route('api.v2.client.leads.create'),
        data: [
            'first_name' => 'Scope',
            'last_name' => 'Test',
            'email' => 'scope.test@example.com',
            'mobile' => '0400000001',
            'postcode' => '3000',
            'amount' => 30000,
        ],
        headers: [
            'Authorization' => 'Bearer '.$response->json('access_token'),
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ],
    )->assertSuccessful();
});

/*
|--------------------------------------------------------------------------
| Personal Access Tokens: Scope Preservation with Hashed Secrets
|--------------------------------------------------------------------------
|
| Personal access tokens created via $user->createToken() must retain
| their requested scopes and grant access to scope-protected endpoints.
|
*/

it('creates a personal access token with correct scopes when secrets are hashed', function () {
    Queue::fake();

    // Ensure a personal access client exists so createToken() can resolve it.
    app(ClientRepository::class)->createPersonalAccessGrantClient('Personal Access Client');

    $user = User::factory()->b2b()->withDefaultGroup()->active()->create();

    $leadToken = $user->createToken('Hashed Secrets PAT', [Scope::SubmitLeads->value])->accessToken;

    expect($leadToken)->not->toBeEmpty();

    postJson(
        uri: route('api.v2.client.leads.create'),
        data: [
            'first_name' => 'PAT',
            'last_name' => 'Test',
            'email' => 'pat.test@example.com',
            'mobile' => '0400000002',
            'postcode' => '4000',
            'amount' => 40000,
        ],
        headers: [
            'Authorization' => "Bearer {$leadToken}",
        ],
    )->assertSuccessful();
});

/*
|--------------------------------------------------------------------------
| Missing Scope: 403 Invalid Scope(s) Provided
|--------------------------------------------------------------------------
|
| When a client credentials token lacks the required scope, the middleware
| must reject the request with 403 and the exact error message the client
| was reporting.
|
*/

it('returns 403 with invalid scope message when client credentials token lacks required scope', function () {
    /** @var Client $client */
    $client = app(ClientRepository::class)->createClientCredentialsGrantClient('No Scope Client');

    // Request a token WITHOUT the leads.submit scope.
    $response = $this->postJson(route('passport.token'), [
        'client_id' => $client->getKey(),
        'client_secret' => $client->plainSecret,
        'grant_type' => 'client_credentials',
        'scope' => '',
    ])->assertOk();

    $group = Group::factory()->hasAttached($client)->create();
    $user = User::factory()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->b2b()
        ->active()
        ->create();

    $this->postJson(
        uri: route('api.v2.client.leads.create'),
        data: [
            'first_name' => 'No',
            'last_name' => 'Scope',
            'email' => 'no.scope@example.com',
            'mobile' => '0400000003',
            'postcode' => '5000',
            'amount' => 50000,
        ],
        headers: [
            'Authorization' => 'Bearer '.$response->json('access_token'),
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ],
    )
        ->assertForbidden()
        ->assertJson(['message' => 'Invalid scope(s) provided.']);
});

it('returns 403 when a personal access token lacks the required scope', function () {
    // Ensure a personal access client exists so createToken() can resolve it.
    app(ClientRepository::class)->createPersonalAccessGrantClient('Personal Access Client');

    $user = User::factory()->b2b()->withDefaultGroup()->active()->create();

    // Create a PAT WITHOUT the leads.submit scope.
    $leadToken = $user->createToken('No Scope PAT')->accessToken;

    postJson(
        uri: route('api.v2.client.leads.create'),
        data: [
            'first_name' => 'No',
            'last_name' => 'Scope',
            'email' => 'no.scope.pat@example.com',
            'mobile' => '0400000004',
            'postcode' => '6000',
            'amount' => 60000,
        ],
        headers: [
            'Authorization' => "Bearer {$leadToken}",
        ],
    )->assertForbidden();
});

/*
|--------------------------------------------------------------------------
| Scope Restriction via oauth_clients.scopes Column
|--------------------------------------------------------------------------
|
| This is the most likely cause of the client's reported 403. When the
| oauth_clients.scopes column is set to a non-null JSON array that does
| not include the required scope, finalizeScopes() silently strips it
| from the token. The client receives a valid token but without the scope,
| resulting in "Invalid scope(s) provided" at the API endpoint.
|
*/

it('returns 403 when a client credentials token is stripped of its scope by the allowed scopes column', function () {
    /** @var Client $client */
    $client = app(ClientRepository::class)->createClientCredentialsGrantClient('Scope-Restricted Client');

    // Simulate a client whose allowed scopes do not include leads.submit —
    // e.g. the scopes column was set to restrict the client to a different scope.
    $client->forceFill(['scopes' => [Scope::WebhookSubscription->value]])->save();

    // Token request succeeds — the scope passes validateScopes (it is registered)
    // but finalizeScopes silently removes it because client->hasScope() returns false.
    $response = postJson(route('passport.token'), [
        'client_id' => $client->getKey(),
        'client_secret' => $client->plainSecret,
        'grant_type' => 'client_credentials',
        'scope' => Scope::SubmitLeads->value,
    ])->assertOk();

    $group = Group::factory()->hasAttached($client)->create();
    $user = User::factory()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->b2b()
        ->active()
        ->create();

    // The token was issued WITHOUT leads.submit — the API must reject it.
    postJson(
        uri: route('api.v2.client.leads.create'),
        data: [
            'first_name' => 'Restricted',
            'last_name' => 'Scope',
            'email' => 'restricted.scope@example.com',
            'mobile' => '0400000005',
            'postcode' => '2000',
            'amount' => 20000,
        ],
        headers: [
            'Authorization' => 'Bearer '.$response->json('access_token'),
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ],
    )
        ->assertForbidden()
        ->assertJson(['message' => 'Invalid scope(s) provided.']);
});

it('treats an empty allowed scopes array as no restriction', function () {
    Queue::fake();

    /** @var Client $client */
    $client = app(ClientRepository::class)->createClientCredentialsGrantClient('Empty Scopes Client');

    // Per the scopes() accessor contract (PR#4425), an empty array normalises
    // to null, which means "no restriction" — not "deny all scopes".
    $client->forceFill(['scopes' => []])->save();

    $response = postJson(route('passport.token'), [
        'client_id' => $client->getKey(),
        'client_secret' => $client->plainSecret,
        'grant_type' => 'client_credentials',
        'scope' => Scope::SubmitLeads->value,
    ])->assertOk();

    $group = Group::factory()->hasAttached($client)->create();
    $user = User::factory()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->b2b()
        ->active()
        ->create();

    // Token must contain the scope and the API call must succeed.
    postJson(
        uri: route('api.v2.client.leads.create'),
        data: [
            'first_name' => 'Empty',
            'last_name' => 'Scopes',
            'email' => 'empty.scopes@example.com',
            'mobile' => '0400000006',
            'postcode' => '3000',
            'amount' => 30000,
        ],
        headers: [
            'Authorization' => 'Bearer '.$response->json('access_token'),
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ],
    )->assertSuccessful();
});
