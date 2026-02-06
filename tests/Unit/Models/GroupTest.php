<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Enums\AuState;
use App\Enums\Crm;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Application\ReferralHub;
use App\Models\Application\ReferralHubAgreementTerms;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Models');

describe(Group::class, function () {
    it('returns a logo for a group', function () {
        $group = Group::factory()->make();
        $group->settings->theme->logoPath = '/some/path/to/logo.png';
        $group->save();

        expect($group->logoPath())->toContain('/some/path/to/logo.png');
    });

    it('returns a default asset image for a group when there is no logo', function () {
        $group = Group::factory()->make();

        expect($group->logoPath())->toBe('/assets/img/no-image.png');
    });

    it('sets the default group slug to a slugified string', function (string $name, string $slug) {
        $group = Group::create([
            'name' => $name,
        ]);

        expect($group)->slug->toBe($slug);
    })->with([
        ['Testing', 'testing'],
        ['Sims Transport Pty Ltd', 'sims-transport'],
        ['Greenwood Finance ATF Greenwood Family Trust', 'greenwood-finance'],
        ['Bob Jones. Finance 123.', 'bob-jones-finance-123'],
    ]);

    it('uses the slug when specified', function () {
        // Slug is not fillable, so this would be an explicit execution
        $group = Group::forceCreate([
            'name' => 'Testing',
            'slug' => 'some-testing',
        ]);

        expect($group)->slug->toBe('some-testing');
    });

    it('can find all referral agreement executor email addresses', function () {
        $group = Group::factory()->create();

        $executor = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $group->id,
        ]);

        $group->users()->saveMany([
            $executor,
            ...User::factory(3)->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        expect($group->referralAgreementExecutorEmailAddresses())
            ->toHaveCount(1)
            ->first()->address->toBe($executor->email)
            ->first()->name->toBe($executor->name);
    });

    it('can find all the active referral agreement executors', function () {
        $group = Group::factory()->create();

        $executors = User::factory(3)->referralAgreementExecutor()->create([
            'default_group_id' => $group->id,
        ]);

        $group->users()->saveMany([
            ...$executors,
            ...User::factory(3)->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        expect($group->referralAgreementExecutors())
            ->toHaveCount(3)
            ->first()->id->toBe($executors->first()->id);
    });

    it('will ignore non-active referral agreement executors', function () {
        $group = Group::factory()->create();

        $executor = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $group->id,
        ]);

        $invalidExecutor = User::factory()->referralAgreementExecutor()->inactive()->create([
            'default_group_id' => $group->id,
        ]);

        $group->users()->saveMany([
            $executor,
            $invalidExecutor,
            ...User::factory(3)->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        expect($group->referralAgreementExecutors())
            ->toHaveCount(1)
            ->first()->id->toBe($executor->id);
    });

    it('will ignore the referral agreement executors that have a different default group', function () {
        $group = Group::factory()->create();

        $executor = User::factory()->referralAgreementExecutor()->create([
            'default_group_id' => $group->id,
        ]);

        $executorDifferentDefault = User::factory()
            ->referralAgreementExecutor()
            ->withDefaultGroup()
            ->createMany(5);

        $group->users()->saveMany([
            $executor,
            ...$executorDifferentDefault,
            ...User::factory(3)->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        expect($group->referralAgreementExecutors())
            ->toHaveCount(1)
            ->first()->id->toBe($executor->id);
    });

    it('can find all the group app managers', function () {
        $group = Group::factory()->create();

        $groupAppManager = User::factory()->active()->groupAppManager()->create([
            'default_group_id' => $group->id,
        ]);

        $group->users()->saveMany([
            $groupAppManager,
            ...User::factory(3)->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        expect($group->groupAppManagers())
            ->toHaveCount(1)
            ->first()->id->toBe($groupAppManager->id);
    });

    it('ignores inactive users when finding group app managers', function () {
        $group = Group::factory()->create();

        $groupAppManager = User::factory()->active()->groupAppManager()->create([
            'default_group_id' => $group->id,
        ]);

        $inactiveGroupAppManager = User::factory()->inactive()->groupAppManager()->create([
            'default_group_id' => $group->id,
        ]);

        $group->users()->saveMany([
            $groupAppManager,
            $inactiveGroupAppManager,
            ...User::factory(3)->create([
                'default_group_id' => $group->id,
            ]),
        ]);

        expect($group->groupAppManagers())
            ->toHaveCount(1)
            ->first()->id->toBe($groupAppManager->id);
    });

    it('can find all agreements the group has engaged in.', function () {
        $group = Group::factory()->create();

        $executor = User::factory()
            ->referralAgreementExecutor()
            ->create([
                'default_group_id' => $group->id,
            ]);

        $hub = ReferralHub::factory()
            ->open()
            ->create([
                'name' => 'LMG Asset Finance',
            ]);

        $terms = ReferralHubAgreementTerms::factory()
            ->available()
            ->create();

        $hub->agreements()->create([
            'group_id' => $group->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'created_by_id' => $executor->id,
            'executed_by_id' => $executor->id,
            'executed_at' => Date::now(),
        ]);

        $hub->agreements()->create([
            'group_id' => $group->id,
            'referral_hub_agreement_terms_id' => $terms->id,
            'created_by_id' => $executor->id,
            'executed_by_id' => $executor->id,
            'executed_at' => Date::now(),
            'terminated_at' => Date::now(),
            'terminated_by_id' => $executor->id,
        ]);

        expect($group->agreements()->get())
            ->toHaveCount(2)
            ->and($group->agreements()->first())
            ->referral_hub_agreement_terms_id->toBe($terms->id)
            ->group_id->toBe($group->id)
            ->created_by_id->toBe($executor->id)
            ->executed_by_id->toBe($executor->id);
    });

    it('formats address localities', function (string $expected, ?string $suburb, ?AuState $state, ?string $postcode) {
        expect(Group::factory()->make([
            'suburb' => $suburb,
            'state' => $state,
            'postcode' => $postcode,
        ])->formatAddressLocality())->toBe($expected);
    })->with([
        'all fields' => ['Adelaide SA 5000', 'Adelaide', AuState::SA, '5000'],
        'all null' => ['', null, null, null],
        'missing state' => ['Adelaide 5000', 'Adelaide', null, '5000'],
    ]);

    it('identifies if group is manheim', function () {
        $group = Group::factory()->make([
            'name' => 'Manheim',
            'slug' => 'manheim',
        ]);

        expect($group->isManheim())->toBeTrue();
    });

    it('identifies if group setting for coPilot processing only is enabled', function () {
        $group = Group::factory()->make();
        $group->settings->usesCoPilotProcessing = true;
        $group->save();

        expect($group->usesCoPilotProcessing())->toBeTrue();

        $group->settings->usesCoPilotProcessing = false;
        $group->save();

        expect($group->usesCoPilotProcessing())->toBeFalse();
    });

    it('will return collection of states from associated users', function () {
        $group = Group::factory()->create([
            'name' => 'My Hub',
            'slug' => 'my-hubm',
            'state' => AuState::NSW,
        ]);

        User::factory()->hasAttached($group)->create(['state' => AuState::NSW]);
        User::factory()->hasAttached($group)->create(['state' => AuState::VIC]);
        User::factory()->hasAttached($group)->create(['state' => AuState::QLD]);

        expect($group->operatingStates())
            ->toHaveCount(3)
            ->toMatchArray([
                AuState::NSW,
                AuState::VIC,
                AuState::QLD,
            ]);
    });

    it('gets on panel lenders associated when a group is created', function () {
        $group = Group::factory()->create();

        expect($group->lenders)->toHaveCount(Lender::onPanel()->count());
    });

    it('creates a formatted full address from the relevant group fields', function (string $expected, ?string $address, ?string $suburb, ?AuState $state, ?string $postcode) {
        $group = Group::factory()->create([
            'address' => $address,
            'suburb' => $suburb,
            'state' => $state,
            'postcode' => $postcode,
        ]);

        expect($group->full_address)->toBe($expected);
    })->with([
        'all fields' => ['123 Fake Street, Sydney, New South Wales 2000', '123 Fake Street', 'Sydney', AuState::NSW, '2000'],
        'missing state' => ['123 Fake Street, Sydney, 2000', '123 Fake Street', 'Sydney', null, '2000'],
        'missing suburb' => ['123 Fake Street, New South Wales 2000', '123 Fake Street', null, AuState::NSW, '2000'],
        'missing address' => ['Sydney, New South Wales 2000', null, 'Sydney', AuState::NSW, '2000'],
        'missing postcode' => ['123 Fake Street, Sydney, New South Wales', '123 Fake Street', 'Sydney', AuState::NSW, null],
        'missing all' => ['', null, null, null, null],
    ]);

    it('creates a customer portal platform domain when creating a new group', function () {
        $group = Group::create([
            'name' => 'Some Company Pty Ltd',
        ]);

        expect($group)
            ->slug->toBe('some-company')
            ->platformDomains->toHaveCount(1);

        expect($group->platformDomains->first())
            ->domain->toBe('some-company.customer.test');
    });

    it('uses the given slug if specified', function () {
        $group = Group::forceCreate([
            'name' => 'Some Company Pty Ltd',
            'slug' => 'custom-slug',
        ]);

        expect($group->platformDomains->first())
            ->domain->toBe('custom-slug.customer.test');
    });

    it('does not create a domain if the slug is empty', function () {
        $group = Group::forceCreate([
            'name' => 'A Test Company Pty Ltd',
            'slug' => 'a-test-company',
        ]);

        expect($group)->slug->toBe('a-test-company');
        expect($group->platformDomains()->where('domain', 'a-test-company.customer.test'))->exists()->toBeTrue();

        $group->slug = null;
        $group->save();

        expect($group->platformDomains())->count()->toBe(1);
    });

    it('creates a customer portal platform domain for an existing group if a matching one does not exist when updating', function () {
        $group = Group::withoutEvents(function () {
            return Group::forceCreate([
                'name' => 'An Existing Company Pty Ltd',
                'slug' => 'an-existing-company',
            ]);
        });

        $group->update([
            'name' => 'Still Here Pty Ltd',
        ]);

        expect($group->platformDomains)
            ->toHaveCount(1)
            ->and($group->platformDomains->first())
            ->domain->toBe('an-existing-company.customer.test');
    });

    it('does not duplicate an existing matching customer portal platform domain', function () {
        $group = Group::forceCreate([
            'name' => 'An Existing Company Pty Ltd',
            'slug' => 'an-existing-company',
        ]);

        expect($group->platformDomains)
            ->toHaveCount(1)
            ->and($group->platformDomains->first())
            ->domain->toBe('an-existing-company.customer.test');

        $group->update([
            'name' => 'Still Here Pty Ltd',
        ]);

        expect($group->refresh()->platformDomains)
            ->toHaveCount(1)
            ->and($group->platformDomains->first())
            ->domain->toBe('an-existing-company.customer.test');
    });

    it('creates a new customer portal platform domain when updating a group slug', function () {
        $group = Group::forceCreate([
            'name' => 'An Existing Company Pty Ltd',
            'slug' => 'an-existing-company',
        ]);

        expect($group->platformDomains()->count())->toBe(1);

        $group->slug = 'still-here';
        $group->save();

        expect($group->refresh()->platformDomains->toBase()->pluck('domain'))
            ->toHaveCount(2)
            ->all()
            ->toMatchArray([
                'an-existing-company.customer.test',
                'still-here.customer.test',
            ]);
    });

    it('identifies a direct originination platform group', function () {
        expect(Group::factory()->directOrigination()->make())->usesOriginationPlatform()->toBe(true)
            ->and(Group::factory()->nodifiCrm()->make())->usesOriginationPlatform()->toBe(false)
            ->and(Group::factory()->mycrm()->make())->usesOriginationPlatform()->toBe(false);
    });

    it('creates partner portal domain for nodificrm groups', function () {
        $group = Group::forceCreate([
            'name' => 'NodifiCRM Broker',
            'crm' => Crm::NodifiCRM,
        ]);

        expect($group->platformDomains()->where('domain', 'nodificrm-broker.introducer.test'))
            ->exists()->toBeTrue();
    });

    it('creates partner portal domain for newcrm groups', function () {
        $group = Group::forceCreate([
            'name' => 'NodifiCRM Broker',
            'crm' => Crm::NewCRM,
        ]);

        expect($group->platformDomains()->where('domain', 'nodificrm-broker.introducer.test'))
            ->exists()->toBeTrue();
    });

    it('does not create partner portal domain for other crm groups', function (?Crm $crm) {
        $group = Group::forceCreate([
            'name' => 'NodifiCRM Broker',
            'crm' => $crm,
        ]);

        expect($group->platformDomains()->where('platform_id', Platform::IntroducerPortal->id()))
            ->doesntExist()->toBeTrue();
    })->with([
        'PSP' => [Crm::PSP],
        'MyCRM' => [Crm::MyCRM],
    ]);

    it('can get the legal_name with a fallback to name', function (?string $legalName, ?string $name, ?string $expectedLegalName) {
        $group = Group::factory()->create([
            'legal_name' => $legalName,
            'name' => $name,
        ]);

        expect($group->legal_name)->toBe($expectedLegalName);
    })->with([
        'no legal name' => [
            null,
            'Some Name',
            'Some Name',
        ],
        'has legal name' => [
            'Some Legal Name',
            'Some Name',
            'Some Legal Name',
        ],
    ]);
});
