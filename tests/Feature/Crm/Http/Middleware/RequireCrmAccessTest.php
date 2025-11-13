<?php

declare(strict_types=1);

use App\Crm\Http\Middleware\RequireCrmAccess;
use App\Models\Application\Group;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('throws an authorization exception when the user is unable to access the new crm', function () {
    $user = tap(User::factory()->create(), function (User $user) {
        $group = Group::factory()
            ->mycrm()
            ->create();

        $user->defaultGroup()->associate($group);
        $user->groups()->attach($group);
    });

    $request = Request::create('test')->setUserResolver(fn () => $user);

    $middleware = app(RequireCrmAccess::class);

    expect(fn () => $middleware->handle($request, fn () => response()->noContent()))
        ->toThrow(AuthorizationException::class, 'You do not have access to the NewCRM.');
});

it('allows access when the user can access the new crm', function () {
    $user = tap(User::factory()->create(), function (User $user) {
        $group = Group::factory()
            ->newcrm()
            ->create();

        $user->defaultGroup()->associate($group);
        $user->groups()->attach($group);
    });

    $request = Request::create('test')->setUserResolver(fn () => $user);

    $middleware = app(RequireCrmAccess::class);

    expect($middleware->handle($request, fn () => response()->noContent()))
        ->toBeInstanceOf(\Symfony\Component\HttpFoundation\Response::class)
        ->getStatusCode()->toBe(204);
});
