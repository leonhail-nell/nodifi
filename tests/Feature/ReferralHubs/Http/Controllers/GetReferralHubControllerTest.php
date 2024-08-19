<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\ReferralHubs\Http\Controllers\GetReferralHubController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

describe(GetReferralHubController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.referral-hubs.show', ['referralHub' => '123456']))->assertUnauthorized();
    });

    it('returns a referral hub', function () {
        $hub = ReferralHub::factory()
            ->open()
            ->createMany(3)
            ->first();

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.show',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response)->assertJsonPath('id', $hub->id));
    });

    it('will return the group phone and email when not set on the referral hub directly', function () {
        $group = Group::factory()->create([
            'phone' => '1300 000 000',
            'email' => 'test@example.com',
        ]);

        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'group_id' => $group->id,
                'phone' => null,
                'email' => null,
            ]);

        getJson(
            uri: route(
                name: 'api.v2.referral-hubs.show',
                parameters: [
                    'referralHub' => $hub->id,
                ]
            ),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->email->toBe('test@example.com')
                ->phone->toBe('1300 000 000')
            );
    });
});
