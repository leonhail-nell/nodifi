<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Enums\Platform;
use App\Exceptions\UserException;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\Group;
use App\Models\Application\PlatformDomain;
use App\Models\Application\ReferralHubAgreement;
use App\Nodifi\Enum\RoleName;
use App\Role;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\travelTo;

uses(TenantedTestCase::class);

it('fetches the next id', function (): void {
    $this->travelTo('2023-12-14 16:18:00.000');

    $this->setSnowflakeWorkerId(31);

    // Reset the sequence to 0 so the hardcoded snowflake ID assertion is stable.
    $this->resetSnowflakeSequence();

    // Make sure that the nextId is the current latest + 1 (because we mock the Snowflake generation)
    $this->assertSame(860177427333378048, User::make()->nextId());
});

it('identifies b2b users', function (): void {
    tap(User::factory()->b2b()->create(), function (User $user) {
        $this->assertTrue($user->isB2b());
    });

    tap(User::factory()->create(), function (User $user) {
        $this->assertFalse($user->isB2b());
    });
});

it('identifies b2c users', function (): void {
    tap(User::factory()->b2c()->create(), function (User $user) {
        $this->assertTrue($user->isB2c());
    });
});

it('identifies active users', function (): void {
    User::factory()->active()->create([
        'email' => 'michael.dyrynda@nodifi.test',
    ]);

    $this->assertTrue(User::active()->where('email', 'michael.dyrynda@nodifi.test')->exists());
    $this->assertTrue(User::inactive()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
});

it('identifies inactive users', function (): void {
    User::factory()->inactive()->create([
        'email' => 'michael.dyrynda@nodifi.test',
    ]);

    $this->assertTrue(User::inactive()->where('email', 'michael.dyrynda@nodifi.test')->exists());
    $this->assertTrue(User::active()->where('email', 'michael.dyrynda@nodifi.test')->doesntExist());
});

test('a user has many connectors', function (): void {
    /** @var \App\User $user */
    $user = User::factory()->create();
    $user->ownedConnectors()->save(
        Connector::factory()->make()->forceFill([
            'connector_type_id' => ConnectorType::where('slug', ConnectorType::NOW_FINANCE)->value('id'),
            'settings' => NowFinance::make([
                'token-key' => 'the token key',
            ]),
        ])
    );

    $this->assertSame(1, $user->ownedConnectors->count());

    tap($user->ownedConnectors->first(), function (Connector $connector) use ($user) {
        $this->assertEqualsCanonicalizing([
            'token_key' => 'the token key',
        ], $connector->settings->toArray());

        $this->assertSame('connector-submission-now-finance', $connector->type->slug);
        $this->assertSame('Now Finance Submission', $connector->type->name);
        $this->assertSame('Submit a Now Finance finance application.', $connector->type->description);

        $this->assertTrue($connector->owner->is($user));
    });
});

it('determines user has single role', function () {
    /** @var \App\User */
    $user = User::factory()->admin()->create();

    $this->assertTrue($user->hasRole(RoleName::Admin->value));
    $this->assertTrue($user->hasRole([
        RoleName::Admin->value,
    ]));

    $this->assertFalse($user->hasRole(RoleName::GroupAppManager->value));
    $this->assertFalse($user->hasRole([
        RoleName::GroupAppManager->value,
    ]));

    $this->assertTrue($user->hasRole(RoleName::Admin));
    $this->assertTrue($user->hasRole([
        RoleName::Admin,
    ]));

    $this->assertFalse($user->hasRole(RoleName::GroupAppManager));
    $this->assertFalse($user->hasRole([
        RoleName::GroupAppManager,
    ]));
});

it('ignores inactive roles', function () {
    $user = User::factory()->create();
    $user->roles()->save(
        Role::factory()->inactive()->make([
            'name' => 'inactive',
        ])
    );

    $this->assertFalse($user->hasRole('inactive'));
});

it('correctly returns a users', function (
    ?string $preferred,
    ?string $first,
    ?string $last,
    string $expected,
) {
    $user = User::factory()->create([
        'preferred_name' => $preferred,
        'first_name' => $first,
        'last_name' => $last,
        'username' => 'michael.scott',
    ]);

    $this->assertSame($expected, $user->name);
})->with('usernameDataProvider');

it('correctly returns whether a user has Nodifi access', function (
    Platform $platform,
    bool $expected,
) {
    $user = User::factory()
        ->create([
            'platform' => (string) $platform->value,
        ]);

    expect($user->isNodifiUser())->toBe($expected);
})->with([
    'Only Nodifi Access' => [fn () => Platform::Nodifi, true],
    'Only Afx Access' => [fn () => Platform::Afx, false],
    'Only Introducer Access' => [fn () => Platform::IntroducerPortal, false],
    'Only Customer Access' => [fn () => Platform::CustomerPortal, false],
]);

it('correctly returns whether a user has Afx access', function (
    Platform $platform,
    bool $expected,
) {
    $user = User::factory()
        ->create([
            'platform' => (string) $platform->value,
        ]);

    expect($user->isAfxUser())->toBe($expected);
})->with([
    'Only Nodifi Access' => [fn () => Platform::Nodifi, false],
    'Only Afx Access' => [fn () => Platform::Afx, true],
    'Only Introducer Access' => [fn () => Platform::IntroducerPortal, false],
    'Only Customer Access' => [fn () => Platform::CustomerPortal, false],
]);

it('can be retrieved from an application after being made inactive', function () {
    $user = User::factory()->inactive()->create();

    $application = Application::factory()->owned($user)->create();

    expect($application->refresh()->owner->id)->toBe($user->id);
});

it('can be retrieved when inactive', function () {
    $user = User::factory()->inactive()->create();

    expect(User::find($user->id)?->id)->toBe($user->id);
});

it('can identify a user can submit a direct referral', function (
    ReferralHubAgreement $agreement,
    bool $expected,
) {
    expect($agreement->executedBy->canCreateDirectReferral())->toBe($expected);
})->with([
    'Active User with an Active Agreement' => [
        fn () => ReferralHubAgreement::factory()->create([
            'executed_by_id' => ($user = User::factory()->withDefaultGroup()->active()->create())->id,
            'group_id' => $user->defaultGroup->id,
        ]), true],
    'Inactive User with an Active Agreement' => [
        fn () => ReferralHubAgreement::factory()->create([
            'executed_by_id' => ($user = User::factory()->withDefaultGroup()->inactive()->create())->id,
            'group_id' => $user->defaultGroup->id,
        ]), false],
    'Active User without an Active Agreement' => [
        fn () => ReferralHubAgreement::factory()->create([
            'executed_by_id' => ($user = User::factory()->withDefaultGroup()->active()->create())->id,
            'group_id' => $user->defaultGroup->id,
            'terminated_at' => now(),
        ]),  false],
    'Inactive User without an Active Agreement' => [
        fn () => ReferralHubAgreement::factory()->create([
            'executed_by_id' => ($user = User::factory()->withDefaultGroup()->inactive()->create())->id,
            'group_id' => $user->defaultGroup->id,
            'terminated_at' => now(),
        ]),  false],
]);

it('can identify if a user can submit a co-pilot', function (
    User $user,
    bool $expected,
) {
    expect($user->canSubmitCoPilot())->toBe($expected);
})->with([
    'Active User with Group Setting set' => [fn () => User::factory()->active()->withDefaultGroup(['platform' => Platform::Nodifi, 'settings' => ['canSubmitCoPilot' => true]])->create(), true],
    'Inactive User with Group Setting set' => [fn () => User::factory()->inactive()->withDefaultGroup(['platform' => Platform::Nodifi, 'settings' => ['canSubmitCoPilot' => true]])->create(), false],
    'Active User without Group Setting set' => [fn () => User::factory()->active()->withDefaultGroup(['platform' => Platform::Nodifi, 'settings' => ['canSubmitCoPilot' => false]])->create(), false],
    'Inactive User without Group Setting set' => [fn () => User::factory()->inactive()->withDefaultGroup(['platform' => Platform::Nodifi, 'settings' => ['canSubmitCoPilot' => false]])->create(), false],
    'Active AFX User without Group Setting set' => [fn () => User::factory()->afx()->active()->withDefaultGroup(['platform' => Platform::Afx, 'settings' => ['canSubmitCoPilot' => false]])->create(), true],
    'Active User without Group Setting set and platform' => [fn () => User::factory()->active()->withDefaultGroup(['settings' => ['canSubmitCoPilot' => false]])->create(), false],
    'Active User without Default Group' => [fn () => User::factory()->active()->create(), false],
]);

it('returns correct platform domain for nodifi user', function () {
    $nodifiGroup = Group::factory()->nodifi()->create();

    $user = User::factory()->nodifi()->create([
        'default_group_id' => $nodifiGroup->id,
    ]);

    expect($user->platformDomain()->domain)->toBe('nodifi-portal.test');
});

it('returns correct platform domain for afx user', function () {
    $afxGroup = Group::factory()->afx()->create();

    $user = User::factory()->afx()->create([
        'default_group_id' => $afxGroup->id,
    ]);

    expect($user->platformDomain()->domain)->toBe('asset-finance-exchange.test');
});

it('returns correct platform domain for introducer user', function () {
    $introducerGroup = Group::factory()->introducer()->create();

    $user = User::factory()->introducer()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    expect($user->platformDomain()->domain)->toBe('portal.introducer.test');
});

it('returns correct platform domain for customer portal user', function () {
    // As part of testing setup platform domains for customer portals have already been created.
    // However, when creating a new Group as below, if we don't explicitly set the slug, it will
    // create a new platform domain for the new slug, which will be newer than the platform_domains
    // created via testing setup.
    //
    // Explicitly set the slug so that another platform_domain is not created.
    $customerGroup = Group::factory()->customer()->create([
        'slug' => 'portal',
    ]);

    $user = User::factory()->customer()->create([
        'default_group_id' => $customerGroup->id,
    ]);

    expect($user->platformDomain()->domain)->toBe('portal.customer.test');
});

it('returns the latest nodifi platform domain', function () {
    $group = Group::factory()->nodifi()->create();

    $user = User::factory()->nodifi()->create([
        'default_group_id' => $group->id,
    ]);

    travelTo('+1 second');

    PlatformDomain::create([
        'platform_id' => Platform::Nodifi->id(),
        'domain' => 'new-nodifi-domain.test',
    ]);

    expect($user->platformDomain()->domain)->toBe('new-nodifi-domain.test');
});

it('returns the latest afx domain', function () {
    $group = Group::factory()->afx()->create();

    $user = User::factory()->afx()->create([
        'default_group_id' => $group->id,
    ]);

    travelTo('+1 second');

    PlatformDomain::create([
        'platform_id' => Platform::Afx->id(),
        'domain' => 'new-afx-domain.test',
    ]);

    expect($user->platformDomain()->domain)->toBe('new-afx-domain.test');
});

it('returns the latest introducer portal domain', function () {
    $introducerGroup = Group::factory()->introducer()->create();

    $user = User::factory()->introducer()->create([
        'default_group_id' => $introducerGroup->id,
    ]);

    travelTo('+1 second');

    $introducerGroup->destinationGroup->forceFill([
        'crm' => Crm::NewCRM,
        'slug' => 'new-domain',
    ])->save();

    expect($user->platformDomain()->domain)->toBe('new-domain.introducer.test');
});

it('returns the latest customer portal domain', function () {
    $group = Group::factory()->customer()->create();

    $user = User::factory()->customer()->create([
        'default_group_id' => $group->id,
    ]);

    travelTo('+1 second');

    $group->slug = 'new-domain';
    $group->save();

    expect($user->platformDomain()->domain)->toBe('new-domain.customer.test');
});

it('will throw if the default group does not exist', function () {
    $user = User::factory()->create([
        'default_group_id' => null,
    ]);

    expect(fn () => $user->defaultGroupOrFail())
        ->toThrow(UserException::class, 'has no default group.');
});

dataset('usernameDataProvider', function () {
    yield 'All null' => [null, null, null, 'michael.scott'];

    yield 'All empty' => ['', '', '', 'michael.scott'];

    yield 'Null preferred, empty parts' => [null, '', '', 'michael.scott'];

    yield 'Null preferred, empty-ish parts' => [null, ' ', ' ', 'michael.scott'];

    yield 'Preferred set' => ['Michael Scott', null, null, 'Michael Scott'];

    yield 'Null preferred, first name set, last name null' => [null, 'Michael', null, 'Michael'];

    yield 'Null preferred, first name null, last name set' => [null, null, 'Scott', 'Scott'];
});
