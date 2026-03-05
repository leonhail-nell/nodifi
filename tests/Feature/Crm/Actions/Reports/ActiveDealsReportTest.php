<?php

declare(strict_types=1);

use App\Crm\Actions\Reports\ActiveDealsReport;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns grouped active deals', function () {
    $user = User::factory()
        ->newcrm()
        ->create();

    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::PaidGoogle])))
        ->submitted()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ])
        ->createMany(4);

    Application::factory()
        ->consumerIndividual()
        ->afterCreating(fn ($application) => $application->leads()->save(Lead::factory()->create(['source' => Source::PaidFacebook])))
        ->submitted()
        ->state([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ])
        ->createMany(3);

    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(2)
        ->create([
            'group_id' => $user->defaultGroup->id,
            'owner_user_id' => $user->id,
        ]);

    $report = app(ActiveDealsReport::class)->__invoke($user->defaultGroup);

    expect($report)->toEqualCanonicalizing([
        ['Paid - Google', 4],
        ['Paid - Facebook', 3],
        ['No Lead Source', 2],
    ]);
});

it('filters active deals by broker', function () {
    $user1 = User::factory()
        ->newcrm()
        ->create();

    $user2 = User::factory()
        ->create([
            'default_group_id' => $user1->default_group_id,
        ]);

    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(4)
        ->create([
            'group_id' => $user1->defaultGroup->id,
            'owner_user_id' => $user1->id,
        ]);

    Application::factory()
        ->consumerIndividual()
        ->submitted()
        ->times(3)
        ->create([
            'group_id' => $user2->defaultGroup->id,
            'owner_user_id' => $user2->id,
        ]);

    $report = app(ActiveDealsReport::class)->__invoke($user1->defaultGroup, collect([$user2]));

    expect($report)->toEqual([
        ['No Lead Source', 3],
    ]);
});
