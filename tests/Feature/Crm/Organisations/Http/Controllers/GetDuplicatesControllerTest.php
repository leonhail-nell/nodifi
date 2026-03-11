<?php

declare(strict_types=1);

use App\Crm\Organisations\Actions\CheckForDuplicates;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns an empty array if there are no duplicates', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user);

    CheckForDuplicates::shouldBeInvoked()
        ->twice()
        ->andReturn(collect());

    getJson(route('api.v2.organisations.duplicates', [
        'entityType' => Kinds\Business::company()->value,
    ]))
        ->assertOk()
        ->assertJson([]);
});

it('returns a list if there are duplicates', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user);

    Organisation::factory()
        ->times(3)
        ->create([
            'owning_broker_group_id' => $user->defaultGroup->id,
            'legal_name' => 'foo',
        ]);

    getJson(route('api.v2.organisations.duplicates', [
        'entityType' => Kinds\Business::company()->value,
        'abn' => '11111111111',
        'acn' => '222222222',
        'legalName' => 'foo',
        'businessName' => 'bar',
    ]))
        ->assertOk()
        ->assertJsonCount(3)
        ->assertJsonStructure([
            '*' => [
                'id',
                'name',
                'abn',
                'acn',
                'createdAt',
                'updatedAt',
                'isArchived',
                'isStrict',
            ],
        ]);
});

it('does not override strict duplicates', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    actingAs($user);

    Organisation::factory()
        ->create([
            'owning_broker_group_id' => $user->defaultGroup->id,
            'abn' => '11111111111',
            'legal_name' => 'foo',
        ]);

    Organisation::factory()
        ->times(3)
        ->create([
            'owning_broker_group_id' => $user->defaultGroup->id,
            'legal_name' => 'foo',
        ]);

    $response = getJson(route('api.v2.organisations.duplicates', [
        'entityType' => Kinds\Business::company()->value,
        'abn' => '11111111111',
        'acn' => '222222222',
        'legalName' => 'foo',
        'businessName' => 'bar',
    ]))
        ->assertOk()
        ->assertJsonCount(4);

    expect(collect($response->json()))
        ->filter->isStrict
        ->toHaveCount(1);

    expect(collect($response->json()))
        ->reject->isStrict
        ->toHaveCount(3);
});
