<?php

declare(strict_types=1);

use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns_the_user', function () {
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
                'commercialScenarios2025' => false,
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
                'canUseEquifax' => false,
                'accountName' => 'Testy Trust Account',
                'bsbNumber' => '123456',
                'accountNumber' => '11111111',
            ],
        ]);
});
