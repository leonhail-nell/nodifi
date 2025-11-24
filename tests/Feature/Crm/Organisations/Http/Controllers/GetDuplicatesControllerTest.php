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
        ->once()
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

    CheckForDuplicates::shouldBeInvoked()
        ->once()
        ->withArgs([$user->defaultGroup, '11111111111', '222222222', 'foo', 'bar'])
        ->andReturn(Organisation::factory()
            ->times(3)
            ->create([
                'owning_broker_group_id' => $user->defaultGroup->id,
            ])
        );

    getJson(route('api.v2.organisations.duplicates', [
        'entityType' => Kinds\Business::company()->value,
        'abn' => '11111111111',
        'acn' => '222222222',
        'legalName' => 'foo',
        'businessName' => 'bar',
    ]))
        ->assertOk()
        ->assertJsonCount(3);
});
