<?php

declare(strict_types=1);

use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use Database\Seeders\Tests\TickFlickTestSeeder;
use Illuminate\Support\Facades\Bus;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

beforeEach(function () {
    $this->seed(TickFlickTestSeeder::class);

    Bus::fake([
        CreateFoldersForApplication::class,
    ]);
});

it('returns ok response', function () {
    $this
        ->actingAs($this->resolveActor('tickflick-2'))
        ->get(route('inertia.tickflick.index'))
        ->assertOk();
});

it('returns false success on initial load', function () {
    $this
        ->actingAs($this->resolveActor('tickflick-2'))
        ->get(route('inertia.tickflick.index'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('TickFlickPage')
            ->where('success', false)
        );
});

it('fails with bad request', function () {
    $user = $this->resolveActor('tickflick-2');

    $this
        ->actingAs($user)
        ->from(route('inertia.tickflick.index'))
        ->followingRedirects()
        ->post(route('inertia.tickflick.store'), [
            'group_id' => '1',
            'owner_user_id' => $user->id,
        ])
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('TickFlickPage')
        )
        ->assertInertiaHasErrors(
            'loan_type',
            'application_type',
            'finance_for_business_purposes',
            'person_1_first_name',
            'person_1_last_name',
            'person_1_email',
            'person_1_mobile',
            'notes',
        );

    $this->assertDatabaseCount(Application::class, 0);
    $this->assertDatabaseCount(Lead::class, 0);
});

it('creates application and lead', function () {
    $user = $this->resolveActor('tickflick-2');

    $this
        ->actingAs($user)
        ->from(route('inertia.tickflick.index'))
        ->followingRedirects()
        ->post(route('inertia.tickflick.store'), [
            'group_id' => $user->groups->first()->id,
            'owner_user_id' => $user->id,
            'loan_type' => 'Unsecured',
            'application_type' => 'Consumer - Individual',
            'finance_for_business_purposes' => 'No',
            'person_1_first_name' => 'Basil',
            'person_1_last_name' => 'Fawlty',
            'person_1_email' => 'a@a.com',
            'person_1_mobile' => '0400000000',
            'notes' => str_pad('', 100, 'z'),
        ]);

    $this->assertDatabaseCount(Application::class, 1);
    $this->assertDatabaseCount(Lead::class, 1);

    $this->assertDatabaseHas(Application::class, [
        'owner_user_id' => $user->id,
    ]);

    expect($user->ownedApplications()->whereHas('leads', fn ($query) => $query->where([
        'person_1_first_name' => 'Basil',
        'person_1_last_name' => 'Fawlty',
    ]))->exists())->toBeTrue();
});

it('passes when authorised user creates tick flick for themselves', function () {
    $user = $this->resolveActor('tickflick-2');

    $this
        ->actingAs($user)
        ->from(route('inertia.tickflick.index'))
        ->followingRedirects()
        ->post(route('inertia.tickflick.store'), [
            'group_id' => $user->groups->first()->id,
            'owner_user_id' => $user->id,
            'loan_type' => 'Unsecured',
            'application_type' => 'Consumer - Individual',
            'finance_for_business_purposes' => 'No',
            'person_1_first_name' => 'Basil',
            'person_1_last_name' => 'Fawlty',
            'person_1_email' => 'a@a.com',
            'person_1_mobile' => '0400000000',
            'notes' => str_pad('', 100, 'z'),
        ])
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('TickFlickPage')
            ->where('success', true)
        );

    $this->assertDatabaseCount(Application::class, 1);
    $this->assertDatabaseCount(Lead::class, 1);
});

it('fails when unauthorised user creates tick flick for themselves', function () {
    $user = $this->resolveActor('tickflick-1');

    $this
        ->actingAs($user)
        ->from(route('inertia.tickflick.index'))
        ->followingRedirects()
        ->post(route('inertia.tickflick.store'), [
            'group_id' => $user->groups->first()->id,
            'owner_user_id' => $user->id,
            'loan_type' => 'Unsecured',
            'application_type' => 'Consumer - Individual',
            'finance_for_business_purposes' => 'No',
            'person_1_first_name' => 'Basil',
            'person_1_last_name' => 'Fawlty',
            'person_1_email' => 'a@a.com',
            'person_1_mobile' => '0400000000',
            'notes' => str_pad('', 100, 'z'),
        ])
        ->assertForbidden();

    $this->assertDatabaseCount(Application::class, 0);
    $this->assertDatabaseCount(Lead::class, 0);
});

it('passes when authorised user creates tick flick for another user', function () {
    $user = $this->resolveActor('tickflick-3');

    $this
        ->actingAs($user)
        ->from(route('inertia.tickflick.index'))
        ->followingRedirects()
        ->post(route('inertia.tickflick.store'), [
            'group_id' => $user->groups->first()->id,
            'owner_user_id' => '2',
            'loan_type' => 'Unsecured',
            'application_type' => 'Consumer - Individual',
            'finance_for_business_purposes' => 'No',
            'person_1_first_name' => 'Basil',
            'person_1_last_name' => 'Fawlty',
            'person_1_email' => 'a@a.com',
            'person_1_mobile' => '0400000000',
            'notes' => str_pad('', 100, 'z'),
        ])
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('TickFlickPage')
            ->where('success', true)
        );

    $this->assertDatabaseCount(Application::class, 1);
    $this->assertDatabaseCount(Lead::class, 1);
});

it('fails when unauthorised user creates tick flick for another user', function () {
    $user = $this->resolveActor('tickflick-1');
    $user->userSetting->update(['can_submit_app_others' => 0]);

    $this
        ->actingAs($user)
        ->from(route('inertia.tickflick.index'))
        ->followingRedirects()
        ->post(route('inertia.tickflick.store'), [
            'group_id' => $user->groups->first()->id,
            'owner_user_id' => '2',
            'loan_type' => 'Unsecured',
            'application_type' => 'Consumer - Individual',
            'finance_for_business_purposes' => 'No',
            'person_1_first_name' => 'Basil',
            'person_1_last_name' => 'Fawlty',
            'person_1_email' => 'a@a.com',
            'person_1_mobile' => '0400000000',
            'notes' => str_pad('', 100, 'z'),
        ])
        ->assertForbidden();

    $this->assertDatabaseCount(Application::class, 0);
    $this->assertDatabaseCount(Lead::class, 0);
});

it('fails when user creates for inaccessible group', function () {
    $user = $this->resolveActor('tickflick-4');

    $this
        ->actingAs($user)
        ->from(route('inertia.tickflick.index'))
        ->followingRedirects()
        ->post(route('inertia.tickflick.store'), [
            'group_id' => '1',
            'owner_user_id' => $user->id,
            'loan_type' => 'Unsecured',
            'application_type' => 'Consumer - Individual',
            'finance_for_business_purposes' => 'No',
            'person_1_first_name' => 'Basil',
            'person_1_last_name' => 'Fawlty',
            'person_1_email' => 'a@a.com',
            'person_1_mobile' => '0400000000',
            'notes' => str_pad('', 100, 'z'),
        ])
        ->assertForbidden();

    $this->assertDatabaseCount(Application::class, 0);
    $this->assertDatabaseCount(Lead::class, 0);
});

it('returns 403 when feature not enabled', function () {
    $user = $this->resolveActor('tickflick-5');

    $this
        ->actingAs($user)
        ->get(route('inertia.tickflick.index'))
        ->assertForbidden();

    $this->assertDatabaseCount(Application::class, 0);
    $this->assertDatabaseCount(Lead::class, 0);
});

it('returns 403 for store when feature not enabled', function () {
    $user = $this->resolveActor('tickflick-5');

    $this
        ->actingAs($user)
        ->post(route('inertia.tickflick.store'), [
            'group_id' => $user->groups->first()->id,
            'owner_user_id' => $user->id,
            'loan_type' => 'Unsecured',
            'application_type' => 'Consumer - Individual',
            'finance_for_business_purposes' => 'No',
            'person_1_first_name' => 'Basil',
            'person_1_last_name' => 'Fawlty',
            'person_1_email' => 'a@a.com',
            'person_1_mobile' => '0400000000',
            'notes' => str_pad('', 100, 'z'),
        ]);

    $this->assertDatabaseCount(Application::class, 0);
    $this->assertDatabaseCount(Lead::class, 0);
});
