<?php

declare(strict_types=1);

namespace Tests\Feature\Leads;

use App\Box\Jobs\CreateFoldersForApplication;
use App\User;
use Illuminate\Support\Facades\Queue;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(
    TenantedTestCase::class,
);

it('it cant create a lead using a PAT without a scope', function () {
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
        ->post(route('api.v2.client.leads.create'), $data, ['Authorization' => "Bearer {$leadToken}"])
        ->assertForbidden();
});

it('it can create a lead using a PAT and triggers box creation', function () {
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
        ->post(route('api.v2.client.leads.create'), $data, ['Authorization' => "Bearer {$leadToken}"])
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
