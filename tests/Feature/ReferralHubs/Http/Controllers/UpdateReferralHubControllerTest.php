<?php

declare(strict_types=1);

use App\Models\Application\ReferralHub;
use App\ReferralHubs\Http\Controllers\UpdateReferralHubController;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateReferralHubController::class, function () {
    it('authenticates the endpoint', function () {
        patchJson(
            uri: route('api.v2.referral-hubs.update', [
                'referralHub' => ReferralHub::factory()->create()->id,
            ]),
        )->assertUnauthorized();
    });

    it('can update the existing referral hub', function () {
        $referralHub = ReferralHub::factory()->create([
            'email' => null,
            'phone' => null,
            'description' => 'This is an old description',
        ]);

        patchJson(
            uri: route('api.v2.referral-hubs.update', [
                'referralHub' => $referralHub->id,
            ]),
            data: [
                'email' => 'referralHub@test.com',
                'phone' => '0419845874',
                'description' => 'This is a test description',
            ],
            headers: $this->authenticateAs($this->resolveActor('group_app_manager')),
        )->assertOk()
            ->tap(fn (TestResponse $response) => expect($response->json())
                ->id->toBe($referralHub->id)
                ->email->toBe('referralHub@test.com')
                ->phone->toBe('0419845874')
                ->description->toBe('This is a test description')
            );
    });
});
