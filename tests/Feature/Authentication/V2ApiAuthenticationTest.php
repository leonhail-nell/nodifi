<?php

declare(strict_types=1);

namespace Tests\Feature\Authentication;

use App\Enums\ClientApi\Scope;
use App\Models\Application\Group;
use App\User;
use Firebase\JWT\JWT;
use Tests\TenantedTestCase;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Authentication');

describe('V2 API Authentication', function () {
    it('allows a mycrm token to access a v2 endpoint', function () {
        $token = 'eyJraWQiOiJWcDcxY0VnUmRKaEp1TzFBaTFhMnhpbU11SEpQb3FmVzc0T0s4MXZYa1JZIiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULlo5czUwclBucTVWWE1OUjhRV0lENkFkbjF4UkQwRUtramtQZGFIZ3hIWUEiLCJpc3MiOiJodHRwczovL3NpdC1hdXRoLm15Y3JtLmZpbmFuY2Uvb2F1dGgyL2F1c3FpN2ppeDdBYXpvVU05MGg3IiwiYXVkIjoiYXBpOi8vc2l0Lm15Y3JtIiwic3ViIjoiRkFTVFRlc3RCcm9rZXJAZ21haWwuY29tIiwiaWF0IjoxNzEyMDEyNDIzLCJleHAiOjE3MTIwMTYwMjMsImNpZCI6IjBvYW82bTAyaWZlMUx4Y09wMGg3IiwidWlkIjoiMDB1MTFldWY4MWloRThMSFAwaDgiLCJzY3AiOlsicHJvZmlsZSIsIm9wZW5pZCIsImVtYWlsIl0sImF1dGhfdGltZSI6MTcxMjAxMjQyMCwiZmFtaWx5SWQiOjMyNDMyNzksImdyb3VwcyI6WyJTSVQuQWR2aXNlciIsIkV2ZXJ5b25lIl19.l2M7oUa5RRM6iXruHS1sxpNZO4A1b8FLVjiY-uEwnUINFDNH-ZoXe5gJyfurokY4V1RWCAr8AG60WtD-5DqimCrmfQyXDe1Xd222zgTNz_8G8X4uJqMNf3efa8JRSjfDOMbm2UE13uEqsaSIW40jIDQHkWL9_MGx3ToEQmUT1Zr34L9WyJfnvLEq12CCWG0MFs4IiZYBG8yExVSjNWD80Y4rDVFn7VuClQH7xfT9zqGO-lupD0x5m-wnD1KWaK_3qlhMKrEYlzUS-y8FP7H1Y7-HteWSos40MwMb1xnD6d2uHeaIiZfD345Mto8Nmv6RJHYY87EmDva4ng6poiQpzg';
        $tokenIssued = 1712012423;
        $tokenExpires = 1712016023;

        JWT::$timestamp = rand($tokenIssued, $tokenExpires);

        User::factory()->active()->create([
            'email' => 'FASTTestBroker@gmail.com',
        ]);

        getJson(route('api.v2.users.current-user'), [
            'Authorization' => "Bearer {$token}",
        ])
            ->assertOk();
    });

    it('it disallows a mycrm token to access a v2 client credentials endpoint', function () {
        $token = 'eyJraWQiOiJWcDcxY0VnUmRKaEp1TzFBaTFhMnhpbU11SEpQb3FmVzc0T0s4MXZYa1JZIiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULlo5czUwclBucTVWWE1OUjhRV0lENkFkbjF4UkQwRUtramtQZGFIZ3hIWUEiLCJpc3MiOiJodHRwczovL3NpdC1hdXRoLm15Y3JtLmZpbmFuY2Uvb2F1dGgyL2F1c3FpN2ppeDdBYXpvVU05MGg3IiwiYXVkIjoiYXBpOi8vc2l0Lm15Y3JtIiwic3ViIjoiRkFTVFRlc3RCcm9rZXJAZ21haWwuY29tIiwiaWF0IjoxNzEyMDEyNDIzLCJleHAiOjE3MTIwMTYwMjMsImNpZCI6IjBvYW82bTAyaWZlMUx4Y09wMGg3IiwidWlkIjoiMDB1MTFldWY4MWloRThMSFAwaDgiLCJzY3AiOlsicHJvZmlsZSIsIm9wZW5pZCIsImVtYWlsIl0sImF1dGhfdGltZSI6MTcxMjAxMjQyMCwiZmFtaWx5SWQiOjMyNDMyNzksImdyb3VwcyI6WyJTSVQuQWR2aXNlciIsIkV2ZXJ5b25lIl19.l2M7oUa5RRM6iXruHS1sxpNZO4A1b8FLVjiY-uEwnUINFDNH-ZoXe5gJyfurokY4V1RWCAr8AG60WtD-5DqimCrmfQyXDe1Xd222zgTNz_8G8X4uJqMNf3efa8JRSjfDOMbm2UE13uEqsaSIW40jIDQHkWL9_MGx3ToEQmUT1Zr34L9WyJfnvLEq12CCWG0MFs4IiZYBG8yExVSjNWD80Y4rDVFn7VuClQH7xfT9zqGO-lupD0x5m-wnD1KWaK_3qlhMKrEYlzUS-y8FP7H1Y7-HteWSos40MwMb1xnD6d2uHeaIiZfD345Mto8Nmv6RJHYY87EmDva4ng6poiQpzg';
        $tokenIssued = 1712012423;
        $tokenExpires = 1712016023;

        JWT::$timestamp = rand($tokenIssued, $tokenExpires);

        User::factory()->active()->create([
            'email' => 'FASTTestBroker@gmail.com',
        ]);

        getJson(route('api.v2.client.groups.team-members', Group::first()), [
            'Authorization' => "Bearer {$token}",
        ])
            ->assertUnauthorized();
    });

    it('allows a Passport token to access a v2 endpoint', function () {
        getJson(route('api.v2.users.current-user'), $this->authenticateAs($this->resolveActor('user')))
            ->assertOk();
    });

    it('disallows a Passport token to access a client credentials v2 endpoint', function () {
        getJson(route('api.v2.client.groups.team-members', Group::first()), $this->authenticateAs($this->resolveActor('user')))
            ->assertForbidden();
    });

    it('disallows a client credentials user to access a v2 endpoint', function () {
        getJson(route('api.v2.users.current-user'), $this->authenticateAsGuest())
            ->assertUnauthorized();
    });

    it('disallows an unauthenticated request to access a v2 endpoint', function () {
        getJson(route('api.v2.users.current-user'))
            ->assertUnauthorized();
    });

    it('allows a client credentials user to access a client credentials endpoint', function () {
        getJson(route('api.v2.client.groups.team-members', Group::first()), $this->authenticateAsGuest(null, Scope::ReadTeamMembers))
            ->assertOk();
    });

    it('disallows an unauthenticated request to access a client credentials endpoint', function () {
        getJson(route('api.v2.client.groups.team-members', Group::first()))
            ->assertUnauthorized();
    });
});
