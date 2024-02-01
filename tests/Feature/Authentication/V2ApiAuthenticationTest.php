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
        $token = 'eyJraWQiOiJ1ZG1ybmpINFU3RzZlSUdKeUxBdUNZTmVIMWtpWXFZcU4tb09FWEtpWXhFIiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULjZiZWV5U2VST3VGcENma1pyVzVfYzV0aF8tU2JBeUJKRE9WUWh3WGlmQW8iLCJpc3MiOiJodHRwczovL3NpdC1hdXRoLm15Y3JtLmZpbmFuY2Uvb2F1dGgyL2F1c3FpN2ppeDdBYXpvVU05MGg3IiwiYXVkIjoiYXBpOi8vc2l0Lm15Y3JtIiwic3ViIjoiRkFTVFRlc3RCcm9rZXJAZ21haWwuY29tIiwiaWF0IjoxNzA0MTY4Nzk2LCJleHAiOjE3MDQxNzIzOTYsImNpZCI6IjBvYW82bTAyaWZlMUx4Y09wMGg3IiwidWlkIjoiMDB1MTFldWY4MWloRThMSFAwaDgiLCJzY3AiOlsib3BlbmlkIiwiZW1haWwiLCJwcm9maWxlIl0sImF1dGhfdGltZSI6MTcwNDE2ODc5NCwiZmFtaWx5SWQiOjMyNDMyNzksImdyb3VwcyI6WyJTSVQuQWR2aXNlciIsIkV2ZXJ5b25lIl19.IubH0rkafS4DLgMEs9bYFCwVv59HIs8DQ2DevxUhw6Y4wMppV9Nz1vkP2DABd3YAnaiobZCOoXGFNtiGcTPKYPewQGlBOwtzJGUy_jR5oXyvYDS0lkyrnriPMFgIEYSkr4psGRjGfjKO3SVfmloruVnZyJXLzoEpp8ZioobLEEzckW0kcFOo_1-d3s1nUuEBbcHTnrrVC9ngrb8DVbLJgTjezUrxl7s4lS639xQ0Vz3WIpoGhfgTTRfA7pai-ozWkZRHk3yfhhSHNsAJAFYFe-_Ouvt8vjLpd7XA6_Sl_jduk-UL9sizHOQs4XPABUrq87tEr5t3MSH2emvgIw8RXg';
        $tokenIssued = 1704168796;
        $tokenExpires = 1704172396;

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
        $token = 'eyJraWQiOiJ1ZG1ybmpINFU3RzZlSUdKeUxBdUNZTmVIMWtpWXFZcU4tb09FWEtpWXhFIiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULjZiZWV5U2VST3VGcENma1pyVzVfYzV0aF8tU2JBeUJKRE9WUWh3WGlmQW8iLCJpc3MiOiJodHRwczovL3NpdC1hdXRoLm15Y3JtLmZpbmFuY2Uvb2F1dGgyL2F1c3FpN2ppeDdBYXpvVU05MGg3IiwiYXVkIjoiYXBpOi8vc2l0Lm15Y3JtIiwic3ViIjoiRkFTVFRlc3RCcm9rZXJAZ21haWwuY29tIiwiaWF0IjoxNzA0MTY4Nzk2LCJleHAiOjE3MDQxNzIzOTYsImNpZCI6IjBvYW82bTAyaWZlMUx4Y09wMGg3IiwidWlkIjoiMDB1MTFldWY4MWloRThMSFAwaDgiLCJzY3AiOlsib3BlbmlkIiwiZW1haWwiLCJwcm9maWxlIl0sImF1dGhfdGltZSI6MTcwNDE2ODc5NCwiZmFtaWx5SWQiOjMyNDMyNzksImdyb3VwcyI6WyJTSVQuQWR2aXNlciIsIkV2ZXJ5b25lIl19.IubH0rkafS4DLgMEs9bYFCwVv59HIs8DQ2DevxUhw6Y4wMppV9Nz1vkP2DABd3YAnaiobZCOoXGFNtiGcTPKYPewQGlBOwtzJGUy_jR5oXyvYDS0lkyrnriPMFgIEYSkr4psGRjGfjKO3SVfmloruVnZyJXLzoEpp8ZioobLEEzckW0kcFOo_1-d3s1nUuEBbcHTnrrVC9ngrb8DVbLJgTjezUrxl7s4lS639xQ0Vz3WIpoGhfgTTRfA7pai-ozWkZRHk3yfhhSHNsAJAFYFe-_Ouvt8vjLpd7XA6_Sl_jduk-UL9sizHOQs4XPABUrq87tEr5t3MSH2emvgIw8RXg';
        $tokenIssued = 1704168796;
        $tokenExpires = 1704172396;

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
