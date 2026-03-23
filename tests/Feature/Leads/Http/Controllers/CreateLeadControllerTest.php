<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;
use App\Enums\Leads\Source;
use App\Enums\RequestHeader;
use App\Models\Application\Group;
use App\Models\Passport\Client;
use App\Nodifi\Enum\Values\Form;
use App\User;
use Illuminate\Support\Facades\Queue;
use Laravel\Passport\Passport;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
)->group('ExternalApi');

it('can create a lead from leadbridge and set the source and form correctly', function () {
    Queue::fake();

    $client = tap(test()->createClient(), fn (Client $client) => $client->update([
        'name' => 'leadbridge',
    ]));

    Passport::actingAsClient($client, scopes: [
        Scope::SubmitLeads->value,
    ]);

    $group = Group::factory()
        ->hasAttached($client)
        ->create();

    $user = User::factory()
        ->for($group, 'defaultGroup')
        ->hasAttached($group)
        ->active()
        ->create();

    $data = [
        'first_name' => 'John',
        'last_name' => 'Sims',
        'email' => 'john.sims@gmail.com',
        'mobile' => '0455678416',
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

    assertDatabaseHas('leads', [
        'person_1_first_name' => 'John',
        'person_1_last_name' => 'Sims',
        'form' => Form::leadBridge()->value,
        'source' => Source::PaidLmgaf->value,
    ]);
});
