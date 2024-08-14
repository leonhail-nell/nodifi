<?php

declare(strict_types=1);

use App\Models\Application\ReferralHub;
use App\ReferralHubs\Http\Controllers\UpdateOwnedReferralHubController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateOwnedReferralHubController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(
            uri: route('api.v2.referral-hubs.owned.update'),
        )->assertUnauthorized();
    });

    it('will throw forbidden if user tries to update without belonging to a hub', function () {
        patchJson(
            uri: route('api.v2.referral-hubs.owned.update'),
            headers: $this->authenticateAs($this->resolveActor('user')),
        )->assertForbidden();
    });

    it('can update the users existing referral hub details', function () {
        $actor = $this->resolveActor('group_app_manager');
        $referralHub = ReferralHub::factory()
            ->for($actor->defaultGroup)
            ->create([
                'email' => null,
                'phone' => null,
                'description' => 'This is an old description',
            ]);

        patchJson(
            uri: route('api.v2.referral-hubs.owned.update'),
            data: [
                'email' => 'referralHub@test.com',
                'phone' => '0419845874',
                'description' => 'This is a test description',
            ],
            headers: $this->authenticateAs($actor),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->id->toBe($referralHub->id)
                ->email->toBe('referralHub@test.com')
                ->phone->toBe('0419845874')
                ->description->toBe('This is a test description')
            );
    });
});
