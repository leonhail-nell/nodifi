<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Models\Application\ReferralHub;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Platform');

it('returns the user', function () {
    $user = $this->resolveActor('user');

    $this
        ->getJson(route('api.v2.users.current-user'), $this->authenticateAs($user))
        ->assertOk()
        ->assertJsonFragment([
            'id' => $user->id,
            'features' => [
                'applications' => false,
                'tickAndFlicks' => false,
                'quotes' => false,
                'scenarios' => false,
                'applicationForms' => false,
                'equifax' => false,
                'integrations' => false,
                'internalUserFeatures' => true,
                'newSubmitViaApi' => false,
                'canCreateReferral' => false,
                'primaryScenarios' => false,
                'nodifiInsights' => false,
                'clientPortal' => false,
                'directIntegrations' => false,
                'applicationInsights' => false,
                'commercialSoleTrader' => false,
                'nodifiInsightsConsole' => false,
            ],
        ]);
});

it('is_authenticated', function () {
    $this
        ->getJson(route('api.v2.users.current-user'))
        ->assertUnauthorized();
});

it('returns broker group banking details', function () {
    $user = $this->resolveActor('user');

    $user->defaultGroup->update([
        'account_name' => 'Testy Trust Account',
        'bsb_number' => '123456',
        'account_number' => '11111111',
    ]);

    $this
        ->getJson(route('api.v2.users.current-user'), $this->authenticateAs($user->refresh()))
        ->assertOk()
        ->assertJsonFragment([
            'id' => $user->id,
            'defaultGroup' => [
                'id' => '1',
                'name' => 'Testing Group',
                'slug' => 'testing-group',
                'groupType' => null,
                'hasIntroducerPlatform' => true,
                'canOwnApplications' => true,
                'parentId' => null,
                'organisationId' => '1',
                'primaryColour' => null,
                'secondaryColour' => null,
                'tertiaryColour' => null,
                'sidebarColour' => null,
                'sidebarTextColour' => null,
                'logoUrl' => null,
                'topSixLenders' => [],
                'widget' => [
                    'originationFee' => null,
                    'customerDiscountRate' => null,
                    'target' => 'Submit as Tick n Flick',
                ],
                'crm' => Crm::MyCRM->value,
                'isHubOwner' => false,
                'canSubmitCoPilot' => false,
                'canUseEquifax' => false,
                'showBrokerAcknowledgement' => false,
                'accountName' => 'Testy Trust Account',
                'bsbNumber' => '123456',
                'accountNumber' => '11111111',
            ],
        ]);
});

it('returns whether the user default group is associated to a referral hub', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup
        ->referralHub()
        ->save(ReferralHub::factory()->make());

    $this
        ->getJson(route('api.v2.users.current-user'), $this->authenticateAs($user->refresh()))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->user->defaultGroup->isHubOwner->toBeTrue();
        });
});

it('returns whether the user default group has equifax access enabled', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canUseEquifax = true;
    $user->defaultGroup->save();

    $this
        ->getJson(route('api.v2.users.current-user'), $this->authenticateAs($user->refresh()))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->user->defaultGroup->canUseEquifax->toBeTrue();
        });
});

it('returns whether the user default group has co-pilot enabled', function () {
    Passport::actingAs($user = $this->resolveActor('user'));

    $user->defaultGroup->settings->canSubmitCoPilot = true;
    $user->defaultGroup->save();

    $this
        ->getJson(route('api.v2.users.current-user'), $this->authenticateAs($user->refresh()))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->user->defaultGroup->canSubmitCoPilot->toBeTrue();
        });
});
