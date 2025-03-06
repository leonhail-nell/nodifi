<?php

declare(strict_types=1);

use App\User;
use Illuminate\Http\Request;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

describe('Request Macros', function () {
    it('will throw if the request does not have a user against it', function () {
        withoutExceptionHandling();
        Request::create('/')->authenticatedUser();
    })->throws(RuntimeException::class);

    it('will return the user if the request is authenticated', function () {
        $user = User::factory()->active()->create();
        $request = Request::create('/')
            ->setUserResolver(fn () => $user);

        expect($request->authenticatedUser())->toBe($user);
    });
});
