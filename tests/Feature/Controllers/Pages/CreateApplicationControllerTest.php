<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Nodifi\Enum\Values\ApplicationType;
use Database\Seeders\Tests\CreateApplicationControllerTestSeeder;
use Illuminate\Support\Facades\Bus;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

beforeEach(function () {
    $this->seed(CreateApplicationControllerTestSeeder::class);

    Bus::fake([
        CreateFoldersForApplication::class,
    ]);

    $this->paginatedDataKey = 'applications';

    $this->paginatedDataFields = [
        'id',
        'ownerUsername',
        'ownerFirstName',
        'ownerLastName',
        'ownerName',
        'name',
        'type',
        'referralType',
        'referralNumber',
        'activeLender',
        'edited',
        'status',
        'stage',
        'target',
        'createdAt',
        'updatedAt',
        'archivedAt',
        'submittedToAssisterAt',
        'submittedToLenderAt',
        'settledAt',
    ];
});

it('renders create application page', function () {
    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.create'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Applications/CreateApplicationPage')
        );
});

it('creates application with permissions and redirect to application page', function () {
    $user = $this->resolveActor('create.application.gam');

    $this->actingAs($user)
        ->from(route('inertia.applications.create'))
        ->followingRedirects()
        ->post(route('inertia.applications.create'), [
            'group_id' => '1',
            'owner_user_id' => $user->id,
            'template' => ApplicationType::consumerIndividual(),
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Applications/ApplicationPage')
        );

    expect($user->applications)->toHaveCount(1);
});

it('returns forbidden when creating application without permissions', function () {
    $user = $this->resolveActor('create.application.user');

    $this->actingAs($user)
        ->from(route('inertia.applications.create'))
        ->followingRedirects()
        ->post(route('inertia.applications.create'), [
            'group_id' => '1',
            'owner_user_id' => $user->id,
            'template' => ApplicationType::consumerIndividual(),
        ])
        ->assertForbidden();

    expect($user->applications)->toHaveCount(0);
});

it('fails to create application with permissions', function () {
    $user = $this->resolveActor('create.application.gam');

    $this->actingAs($user)
        ->from(route('inertia.applications.create'))
        ->followingRedirects()
        ->post(route('inertia.applications.create'), [
            'group_id' => '1',
            'owner_user_id' => $user->id,
            'template' => 'blah',
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Applications/CreateApplicationPage')
            ->where('application', false)
        );

    expect($user->applications)->toHaveCount(0);
});
