<?php

declare(strict_types=1);

namespace Tests\Feature\Authentication;

use App\Enums\ClientApi\Scope;
use App\Models\Application\Group;
use App\User;
use Firebase\JWT\JWT;
use GuzzleHttp\Psr7\Response;
use Tests\Concerns\MocksGuzzle;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class, MocksGuzzle::class)
    ->group('Authentication');

describe('V2 API Authentication', function () {
    it('allows a mycrm token to access a v2 endpoint', function () {
        test()->travelTo('2024-07-01 14:02:00');

        $this->mockGuzzle([
            new Response(body: json_encode([
                'keys' => [[
                    'kty' => 'RSA',
                    'alg' => 'RS256',
                    'kid' => '4XQp8eLs7OEf_QK-3Y_a_MGpuThHQlmi2baeaHuFS4I',
                    'use' => 'sig',
                    'e' => 'AQAB',
                    'n' => '0KUTF4Upgnr6Z-8GbVEiBGVSyv9Zm_6KQZCaTZCDwfgigMu6kaXoc0R7eqTz88gwNv4_C4RSZzwgnR5a5ZqzxJPcPvuVCW5SNTWYDulSkGGHCxIEQDfyqAAXTBjWRvDvp3h6cc32MPgkCylyIyGBgkiiCb9tN5MIR2Tq4TJ4ASDY4ouf3ST-ddmoJNKkIC06TsDA3T0zqW8C0Yw4mq6Zeo6LCgf7ED5isJ12RIFp2dOWTBFWY1n4Pud2zZiGUwMD5tXYkHXY4XeUzt1IXlbyhAcZc8cs5lwzKBot5GL1PCGZknDTy4Ja6CmVEa9cXOQJTNvN_26ovMw4RQCyCn8FhQ',
                ]],
            ])),
        ]);

        $token = 'eyJraWQiOiI0WFFwOGVMczdPRWZfUUstM1lfYV9NR3B1VGhIUWxtaTJiYWVhSHVGUzRJIiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULlhpd2lhWTBRdmRONWlDRFpvZVI5U1BNUGxoZU05TkozZDJ4SWRzTnVaNEUiLCJpc3MiOiJodHRwczovL3NpdC1hdXRoLm15Y3JtLmZpbmFuY2Uvb2F1dGgyL2F1c3FpN2ppeDdBYXpvVU05MGg3IiwiYXVkIjoiYXBpOi8vc2l0Lm15Y3JtIiwic3ViIjoiRkFTVFRlc3RCcm9rZXJAZ21haWwuY29tIiwiaWF0IjoxNzE5ODA4MDc1LCJleHAiOjE3MTk4MTE2NzUsImNpZCI6IjBvYW82bTAyaWZlMUx4Y09wMGg3IiwidWlkIjoiMDB1MTFldWY4MWloRThMSFAwaDgiLCJzY3AiOlsib3BlbmlkIiwicHJvZmlsZSIsImVtYWlsIl0sImF1dGhfdGltZSI6MTcxOTgwODA3MiwiZmFtaWx5SWQiOjMyNDMyNzksImdyb3VwcyI6WyJTSVQuQWR2aXNlciIsIkV2ZXJ5b25lIl19.SVskPyA-Wj6XZZsg9OrWc68pnhaIcHsmEVCuxsPNNWbIZsdalp13b0RznhR8gJ8oBvgBIbIcOGnN9On9O-ODiNHKcLddcy9P1aURvl2kVWsbiarTPfYNO3k2r2DTsWUqCqIuXSR98z489XzYKfbWo47EtLS9i0Jre3yb6EB0Njsi2Xn0YfzsiktFZwWB6XhKk1nW7SkJT2TCJuU20HbzfZMpSmTkd5MWlGymAJQoGzk-JulZNVgnY1pl9QeE7eARWm9QEKVOo8CxJiojlWDO2xgUZSieP9R_QNaIhzgHZrt39ETPhXc1zKppdLWQEyBo5Rnkj3KJiEdcbg2Dt2yXBw';
        $tokenIssued = 1719808075;
        $tokenExpires = 1719811675;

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
        test()->travelTo('2024-07-01 14:02:00');

        $this->mockGuzzle([
            new Response(body: json_encode([
                'keys' => [[
                    'kty' => 'RSA',
                    'alg' => 'RS256',
                    'kid' => '4XQp8eLs7OEf_QK-3Y_a_MGpuThHQlmi2baeaHuFS4I',
                    'use' => 'sig',
                    'e' => 'AQAB',
                    'n' => '0KUTF4Upgnr6Z-8GbVEiBGVSyv9Zm_6KQZCaTZCDwfgigMu6kaXoc0R7eqTz88gwNv4_C4RSZzwgnR5a5ZqzxJPcPvuVCW5SNTWYDulSkGGHCxIEQDfyqAAXTBjWRvDvp3h6cc32MPgkCylyIyGBgkiiCb9tN5MIR2Tq4TJ4ASDY4ouf3ST-ddmoJNKkIC06TsDA3T0zqW8C0Yw4mq6Zeo6LCgf7ED5isJ12RIFp2dOWTBFWY1n4Pud2zZiGUwMD5tXYkHXY4XeUzt1IXlbyhAcZc8cs5lwzKBot5GL1PCGZknDTy4Ja6CmVEa9cXOQJTNvN_26ovMw4RQCyCn8FhQ',
                ]],
            ])),
        ]);

        $token = 'eyJraWQiOiI0WFFwOGVMczdPRWZfUUstM1lfYV9NR3B1VGhIUWxtaTJiYWVhSHVGUzRJIiwiYWxnIjoiUlMyNTYifQ.eyJ2ZXIiOjEsImp0aSI6IkFULlhpd2lhWTBRdmRONWlDRFpvZVI5U1BNUGxoZU05TkozZDJ4SWRzTnVaNEUiLCJpc3MiOiJodHRwczovL3NpdC1hdXRoLm15Y3JtLmZpbmFuY2Uvb2F1dGgyL2F1c3FpN2ppeDdBYXpvVU05MGg3IiwiYXVkIjoiYXBpOi8vc2l0Lm15Y3JtIiwic3ViIjoiRkFTVFRlc3RCcm9rZXJAZ21haWwuY29tIiwiaWF0IjoxNzE5ODA4MDc1LCJleHAiOjE3MTk4MTE2NzUsImNpZCI6IjBvYW82bTAyaWZlMUx4Y09wMGg3IiwidWlkIjoiMDB1MTFldWY4MWloRThMSFAwaDgiLCJzY3AiOlsib3BlbmlkIiwicHJvZmlsZSIsImVtYWlsIl0sImF1dGhfdGltZSI6MTcxOTgwODA3MiwiZmFtaWx5SWQiOjMyNDMyNzksImdyb3VwcyI6WyJTSVQuQWR2aXNlciIsIkV2ZXJ5b25lIl19.SVskPyA-Wj6XZZsg9OrWc68pnhaIcHsmEVCuxsPNNWbIZsdalp13b0RznhR8gJ8oBvgBIbIcOGnN9On9O-ODiNHKcLddcy9P1aURvl2kVWsbiarTPfYNO3k2r2DTsWUqCqIuXSR98z489XzYKfbWo47EtLS9i0Jre3yb6EB0Njsi2Xn0YfzsiktFZwWB6XhKk1nW7SkJT2TCJuU20HbzfZMpSmTkd5MWlGymAJQoGzk-JulZNVgnY1pl9QeE7eARWm9QEKVOo8CxJiojlWDO2xgUZSieP9R_QNaIhzgHZrt39ETPhXc1zKppdLWQEyBo5Rnkj3KJiEdcbg2Dt2yXBw';
        $tokenIssued = 1719808075;
        $tokenExpires = 1719811675;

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
