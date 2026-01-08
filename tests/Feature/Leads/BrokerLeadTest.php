<?php

declare(strict_types=1);

namespace Tests\Feature\Leads;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\ClientApi\Scope;
use App\Enums\RequestHeader;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Facades\Queue;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseEmpty;
use function Pest\Laravel\assertDatabaseHas;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
)->group('ExternalApi');

it('cant create a lead using a PAT without a scope', function () {
    $user = User::factory()->b2b()->withDefaultGroup()->active()->create();

    $leadToken = $user->createToken('Lead Token')->accessToken;

    $data = [
        'first_name' => 'John',
        'last_name' => 'Sims',
        'email' => 'john.sims@gmail.com',
        'phone' => '0455678416',
        'postcode' => '5000',
        'amount' => 50000,
    ];

    $this
        ->postJson(route('api.v2.client.leads.create'), $data, [
            'Authorization' => "Bearer {$leadToken}",
        ])
        ->assertForbidden();
});

it('can create a lead using a PAT and triggers box creation', function () {
    Queue::fake([
        CreateFoldersForApplication::class,
    ]);

    $user = User::factory()->b2b()->withDefaultGroup()->active()->create();

    $leadToken = $user->createToken('Lead Token', ['leads.submit'])->accessToken;

    $data = [
        'first_name' => 'John',
        'last_name' => 'Sims',
        'email' => 'john.sims@gmail.com',
        'mobile' => '0455678416',
        'postcode' => '5000',
        'amount' => 50000,
        'external_id' => 'abc123',
        'utm_source' => 'facebook',
    ];

    $this
        ->postJson(route('api.v2.client.leads.create'), $data, [
            'Authorization' => "Bearer {$leadToken}",
        ])
        ->assertSuccessful();

    assertDatabaseHas('leads', [
        'person_1_first_name' => 'John',
        'person_1_last_name' => 'Sims',
        'person_1_email' => 'john.sims@gmail.com',
        'person_1_mobile' => '0455678416',
        'person_1_address_1_postcode' => '5000',
        'purchase_1_purchase_price' => 50000,
        'external_id' => 'abc123',
        'utm_source' => 'facebook',
    ]);

    assertDatabaseHas('applications', [
        'owner_user_id' => $user->id,
        'group_id' => $user->default_group_id,
        'status' => 'Draft',
        'stage' => 'Active',
    ]);

    Queue::assertPushed(CreateFoldersForApplication::class);
});

it('does not use request headers for group and user when using a PAT', function () {
    Queue::fake();

    $user = User::factory()->b2b()->withDefaultGroup()->active()->create();
    $otherUser = User::factory()->b2b()->withDefaultGroup()->active()->create();

    $leadToken = $user->createToken('Lead Token', ['leads.submit'])->accessToken;

    $data = [
        'first_name' => 'John',
        'last_name' => 'Sims',
        'email' => 'john.sims@gmail.com',
        'mobile' => '0455678416',
        'postcode' => '5000',
        'amount' => 50000,
        'external_id' => 'abc123',
        'utm_source' => 'facebook',
    ];

    $this
        ->postJson(route('api.v2.client.leads.create'), $data, [
            RequestHeader::NodifiGroupId->value => $otherUser->default_group_id,
            RequestHeader::NodifiUserId->value => $otherUser->id,
            'Authorization' => "Bearer {$leadToken}",
        ])
        ->assertSuccessful();

    assertDatabaseHas('leads', [
        'person_1_first_name' => 'John',
        'person_1_last_name' => 'Sims',
        'person_1_email' => 'john.sims@gmail.com',
        'person_1_mobile' => '0455678416',
        'person_1_address_1_postcode' => '5000',
        'purchase_1_purchase_price' => 50000,
        'external_id' => 'abc123',
        'utm_source' => 'facebook',
    ]);

    assertDatabaseHas('applications', [
        'owner_user_id' => $user->id,
        'group_id' => $user->default_group_id,
        'status' => 'Draft',
        'stage' => 'Active',
    ]);
});

it('can create a lead using a PAT with request headers', function () {
    Queue::fake();

    $user = User::factory()->b2b()->withDefaultGroup()->active()->create();

    $leadToken = $user->createToken('Lead Token', ['leads.submit'])->accessToken;

    $data = [
        'first_name' => 'John',
        'last_name' => 'Sims',
        'email' => 'john.sims@gmail.com',
        'mobile' => '0455678416',
        'postcode' => '5000',
        'amount' => 50000,
        'external_id' => 'abc123',
        'utm_source' => 'facebook',
    ];

    $this
        ->postJson(route('api.v2.client.leads.create'), $data, ['Authorization' => "Bearer {$leadToken}"])
        ->assertSuccessful();

    assertDatabaseHas('leads', [
        'person_1_first_name' => 'John',
        'person_1_last_name' => 'Sims',
        'person_1_email' => 'john.sims@gmail.com',
        'person_1_mobile' => '0455678416',
        'person_1_address_1_postcode' => '5000',
        'purchase_1_purchase_price' => 50000,
        'external_id' => 'abc123',
        'utm_source' => 'facebook',
    ]);

    assertDatabaseHas('applications', [
        'owner_user_id' => $user->id,
        'group_id' => $user->default_group_id,
        'status' => 'Draft',
        'stage' => 'Active',
    ]);

    Queue::assertPushed(CreateFoldersForApplication::class);
});

it('can create a lead using client credentials with a scope and headers', function () {
    Queue::fake();

    /** @var \App\Models\Passport\Client */
    $client = test()->createClient();

    Passport::actingAsClient(client: $client, scopes: [
        Scope::SubmitLeads->value,
    ]);

    $group = Group::factory()->hasAttached($client)->create();
    $user = User::factory()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->b2b()
        ->active()
        ->create();

    $data = [
        'first_name' => 'John',
        'last_name' => 'Sims',
        'email' => 'john.sims@gmail.com',
        'phone' => '0455678416',
        'postcode' => '5000',
        'amount' => 50000,
    ];

    $this->postJson(
        uri: route('api.v2.client.leads.create'),
        data: $data,
        headers: [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
        ->assertSuccessful();

    assertDatabaseHas(Application::class, [
        'owner_user_id' => $user->id,
        'group_id' => $group->id,
        'status' => 'Draft',
        'stage' => 'Active',
    ]);

    Queue::assertPushed(CreateFoldersForApplication::class);
});

it('requires request headers when using client credentials', function () {
    /** @var \App\Models\Passport\Client */
    $client = test()->createClient();

    Passport::actingAsClient(client: $client, scopes: [
        Scope::SubmitLeads->value,
    ]);

    $data = [
        'first_name' => 'John',
        'last_name' => 'Sims',
        'email' => 'john.sims@gmail.com',
        'phone' => '0455678416',
        'postcode' => '5000',
        'amount' => 50000,
    ];

    $this->postJson(uri: route('api.v2.client.leads.create'), data: $data)
        ->assertForbidden()
        ->assertJson(fn (AssertableJson $json) => $json->where('message', 'Missing request headers.'));

    assertDatabaseEmpty('applications');
    assertDatabaseEmpty('leads');
});

it('requires that user is active', function () {
    Queue::fake();

    /** @var \App\Models\Passport\Client */
    $client = test()->createClient();

    Passport::actingAsClient(client: $client, scopes: [
        Scope::SubmitLeads->value,
    ]);

    $group = Group::factory()->create();
    $user = User::factory()
        ->hasAttached($group)
        ->b2b()
        ->create();

    $data = [
        'first_name' => 'John',
        'last_name' => 'Sims',
        'email' => 'john.sims@gmail.com',
        'phone' => '0455678416',
        'postcode' => '5000',
        'amount' => 50000,
    ];

    $this->postJson(
        uri: route('api.v2.client.leads.create'),
        data: $data,
        headers: [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
        ->assertForbidden()
        ->assertJson(fn (AssertableJson $json) => $json->where('message', 'Group or user inaccessible.'));

    assertDatabaseEmpty('applications');
    assertDatabaseEmpty('leads');
});

it('requires that user is in the specified group', function () {
    Queue::fake();

    /** @var \App\Models\Passport\Client */
    $client = test()->createClient();

    Passport::actingAsClient(client: $client, scopes: [
        Scope::SubmitLeads->value,
    ]);

    $group = Group::factory()->create();
    $user = User::factory()
        ->withDefaultGroup()
        ->b2b()
        ->create();

    $data = [
        'first_name' => 'John',
        'last_name' => 'Sims',
        'email' => 'john.sims@gmail.com',
        'phone' => '0455678416',
        'postcode' => '5000',
        'amount' => 50000,
    ];

    $this->postJson(
        uri: route('api.v2.client.leads.create'),
        data: $data,
        headers: [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
        ->assertForbidden()
        ->assertJson(fn (AssertableJson $json) => $json->where('message', 'Group or user inaccessible.'));

    assertDatabaseEmpty('applications');
    assertDatabaseEmpty('leads');
});

it('requires that client credentials have access to group and user', function () {
    Queue::fake();

    /** @var \App\Models\Passport\Client */
    $client = test()->createClient();

    Passport::actingAsClient(client: $client, scopes: [
        Scope::SubmitLeads->value,
    ]);

    $group = Group::factory()->create();
    $user = User::factory()
        ->hasAttached($group)
        ->b2b()
        ->active()
        ->create();

    $data = [
        'first_name' => 'John',
        'last_name' => 'Sims',
        'email' => 'john.sims@gmail.com',
        'phone' => '0455678416',
        'postcode' => '5000',
        'amount' => 50000,
    ];

    $this->postJson(
        uri: route('api.v2.client.leads.create'),
        data: $data,
        headers: [
            RequestHeader::NodifiGroupId->value => $group->id,
            RequestHeader::NodifiUserId->value => $user->id,
        ])
        ->assertForbidden()
        ->assertJson(fn (AssertableJson $json) => $json->where('message', 'Group or user inaccessible.'));

    assertDatabaseEmpty('applications');
    assertDatabaseEmpty('leads');
});
