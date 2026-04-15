<?php

declare(strict_types=1);

use App\Data\FeatureStatusData;
use App\Events\EquifaxEnabled;
use App\User;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('Equifax');

it('authenticates the endpoint', function () {
    patchJson(route('api.v2.equifax-reports.group.enable'))->assertUnauthorized();
});

it('authorises the endpoint', function () {
    patchJson(
        uri: route('api.v2.equifax-reports.group.enable'),
        headers: $this->authenticateAs($this->resolveActor('user'))
    )->assertForbidden();
});

it('disallows a group user to enable equifax setting of a group', function () {
    Event::fake(EquifaxEnabled::class);

    patchJson(
        uri: route('api.v2.equifax-reports.group.enable'),
        headers: $this->authenticateAs($this->resolveActor('user'))
    )->assertForbidden();

    Event::assertNotDispatched(EquifaxEnabled::class);
});

it('disallows access if the user does not have a default group', function () {
    /** @var User */
    $actor = $this->resolveActor('group_app_manager');
    $actor->defaultGroup()->dissociate()->save();

    patchJson(
        uri: route('api.v2.equifax-reports.group.enable'),
        headers: $this->authenticateAs($actor)
    )->assertForbidden();
});

it('allows a group app manager to enable equifax setting of a group', function () {
    Event::fake(EquifaxEnabled::class);

    $actor = $this->resolveActor('group_app_manager');
    $actor->defaultGroup->settings->canUseEquifax = false;
    $actor->defaultGroup->save();

    patchJson(
        uri: route('api.v2.equifax-reports.group.enable'),
        headers: $this->authenticateAs($actor)
    )
        ->assertOk()
        ->tap(function ($response) {
            expect($response)
                ->toHaveDataStructure(FeatureStatusData::class)
                ->and($response->json())
                ->enabled->toBeTrue();
        });

    expect($actor->refresh())
        ->defaultGroup->settings->canUseEquifax->toBeTrue();

    Event::assertDispatched(function (EquifaxEnabled $event) use ($actor) {
        return $event->user->is($actor)
            && $event->group->is($actor->defaultGroup);
    });
});

it('allows a tenant app manager to enable equifax setting of a group', function () {
    Event::fake(EquifaxEnabled::class);

    $actor = $this->resolveActor('tenant_app_manager');
    $actor->defaultGroup->settings->canUseEquifax = false;
    $actor->defaultGroup->save();

    patchJson(
        uri: route('api.v2.equifax-reports.group.enable'),
        headers: $this->authenticateAs($actor)
    )
        ->assertOk()
        ->tap(function ($response) {
            expect($response)
                ->toHaveDataStructure(FeatureStatusData::class)
                ->and($response->json())
                ->enabled->toBeTrue();
        });

    expect($actor->refresh())
        ->defaultGroup->settings->canUseEquifax->toBeTrue();

    Event::assertDispatched(function (EquifaxEnabled $event) use ($actor) {
        return $event->user->is($actor)
            && $event->group->is($actor->defaultGroup);
    });
});

it('disallows an admin to enable equifax setting of a group', function () {
    Event::fake(EquifaxEnabled::class);

    patchJson(
        uri: route('api.v2.equifax-reports.group.enable'),
        headers: $this->authenticateAs($this->resolveActor('admin'))
    )->assertForbidden();

    Event::assertNotDispatched(EquifaxEnabled::class);
});
