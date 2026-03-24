<?php

declare(strict_types=1);

use App\Crm\Actions\ConfigurePartnerPortal;
use App\Crm\Enums\IntroducerAgreementType;
use App\Enums\Platform;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('does nothing for an individual with no introducer group and agreement type None', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->asSoleTrader()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::None,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $individual->refresh();

    expect($individual->sole_trader_introducer_group)->toBeNull();
    expect($owningBrokerGroup->partners()->count())->toBe(0);
});

it('creates a partner portal for an individual sole trader with no introducer group and agreement type PrivatePaid', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->asSoleTrader()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $individual->refresh();

    expect($owningBrokerGroup->partners()->count())->toBe(1);

    $partnerPortal = $owningBrokerGroup->partners()->first();

    expect($partnerPortal)
        ->platform->toBe(Platform::IntroducerPortal)
        ->name->toBe($individual->display_name)
        ->slug->toBe('introducer-'.Str::slug($individual->display_name).'-for-'.Str::slug($owningBrokerGroup->name))
        ->active->toBeTrue()
        ->crm->toBeNull()
        ->users->toHaveCount(1)
        ->users->get(0)->email->toBe($individual->email)
        ->users->get(0)->defaultGroup->id->toBe($partnerPortal->id)
        ->users->get(0)->platform->toBe(Platform::IntroducerPortal->value)
        ->users->get(0)->password->toBeNull()
        ->users->get(0)->active->toBe(0)
        ->users->get(0)->userSetting->introducer_email->toBe($individual->email)
        ->users->get(0)->userSetting->introducer_phone->value()->toBe($individual->phone->value())
        ->users->get(0)->userSetting->introducer->toBeOne()
        ->users->get(0)->individuals->get(0)->id->toBe($individual->id);
});

it('creates a partner portal for an individual sole trader with no introducer group and agreement type PrivateUnpaid', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->asSoleTrader()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::PrivateUnpaid,
            'email' => 'foo@bar.test',
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $individual->refresh();

    expect($owningBrokerGroup->partners()->count())->toBe(1);

    $partnerPortal = $owningBrokerGroup->partners()->first();

    expect($partnerPortal)
        ->platform->toBe(Platform::IntroducerPortal)
        ->name->toBe($individual->display_name)
        ->active->toBeTrue()
        ->crm->toBeNull()
        ->users->toHaveCount(1)
        ->users->get(0)->email->toBe('foo@bar.test')
        ->users->get(0)->defaultGroup->id->toBe($partnerPortal->id)
        ->users->get(0)->individuals->toHaveCount(1)
        ->users->get(0)->platform->toBe(Platform::IntroducerPortal->value)
        ->users->get(0)->password->toBeNull()
        ->users->get(0)->active->toBe(0)
        ->users->get(0)->userSetting->introducer_email->toBe($individual->email)
        ->users->get(0)->userSetting->introducer_phone->value()->toBe($individual->phone->value())
        ->users->get(0)->individuals->get(0)->id->toBe($individual->id);
});

it('creates a partner portal for an individual sole trader with no email address', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->asSoleTrader()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
            'email' => null,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $individual->refresh();

    expect($owningBrokerGroup->partners()->count())->toBe(1);

    $partnerPortal = $owningBrokerGroup->partners()->first();

    expect($partnerPortal)
        ->platform->toBe(Platform::IntroducerPortal)
        ->name->toBe($individual->display_name)
        ->slug->toBe('introducer-'.Str::slug($individual->display_name).'-for-'.Str::slug($owningBrokerGroup->name))
        ->active->toBeTrue()
        ->crm->toBeNull()
        ->users->toHaveCount(1)
        ->users->get(0)->email->toBe('')
        ->users->get(0)->defaultGroup->id->toBe($partnerPortal->id)
        ->users->get(0)->platform->toBe(Platform::IntroducerPortal->value)
        ->users->get(0)->password->toBeNull()
        ->users->get(0)->active->toBe(0)
        ->users->get(0)->userSetting->introducer_email->toBe($individual->email)
        ->users->get(0)->userSetting->introducer_phone->value()->toBe($individual->phone->value())
        ->users->get(0)->individuals->get(0)->id->toBe($individual->id);
});

it('does nothing for an individual sole trader with no introducer group and agreement type AFX', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->asSoleTrader()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::AFX,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $individual->refresh();

    expect($owningBrokerGroup->partners()->count())->toBe(0);
});

it('does nothing for an individual who is not a sole trader and has no introducer group', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $individual->refresh();

    expect($individual->sole_trader_introducer_group)->toBeNull();
    expect($owningBrokerGroup->partners()->count())->toBe(0);
});

it('disables the partner portal for an individual who is not a sole trader but has an introducer group', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $partnerPortal = $owningBrokerGroup->partners()->forceCreate([
        'platform' => Platform::IntroducerPortal,
        'name' => 'Test Partner Portal',
        'active' => true,
        'crm' => null,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'is_sole_trader' => false,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $partnerPortal->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);
    $introducerUser->groups()->attach($partnerPortal);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $partnerPortal->refresh();

    expect($partnerPortal->active)->toBeFalse();
});

it('disables the partner portal for an individual sole trader with partner portal and agreement type None', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $partnerPortal = $owningBrokerGroup->partners()->forceCreate([
        'platform' => Platform::IntroducerPortal,
        'name' => 'Test Partner Portal',
        'active' => true,
        'crm' => null,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->asSoleTrader()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::None,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $partnerPortal->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);
    $introducerUser->groups()->attach($partnerPortal);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $partnerPortal->refresh();

    expect($partnerPortal->active)->toBeFalse();
});

it('enables an inactive partner portal for an individual sole trader with agreement type PrivatePaid', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $partnerPortal = $owningBrokerGroup->partners()->forceCreate([
        'platform' => Platform::IntroducerPortal,
        'name' => 'Test Partner Portal',
        'active' => false,
        'crm' => null,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->asSoleTrader()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $partnerPortal->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);
    $introducerUser->groups()->attach($partnerPortal);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $partnerPortal->refresh();

    expect($partnerPortal->active)->toBeTrue();
});

it('enables an inactive partner portal for an individual sole trader with agreement type PrivateUnpaid', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $partnerPortal = $owningBrokerGroup->partners()->forceCreate([
        'platform' => Platform::IntroducerPortal,
        'name' => 'Test Partner Portal',
        'active' => false,
        'crm' => null,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->asSoleTrader()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::PrivateUnpaid,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $partnerPortal->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);
    $introducerUser->groups()->attach($partnerPortal);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $partnerPortal->refresh();

    expect($partnerPortal->active)->toBeTrue();
});

it('keeps an active partner portal enabled for an individual sole trader with agreement type PrivatePaid', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $partnerPortal = $owningBrokerGroup->partners()->forceCreate([
        'platform' => Platform::IntroducerPortal,
        'name' => 'Test Partner Portal',
        'active' => true,
        'crm' => null,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->asSoleTrader()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $partnerPortal->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);
    $introducerUser->groups()->attach($partnerPortal);

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $partnerPortal->refresh();

    expect($partnerPortal->active)->toBeTrue();
});

it('does nothing for an individual sole trader with an AFX group', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $afxGroup = Group::factory()->afx()->create([
        'active' => true,
    ]);

    $individual = Individual::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->asSoleTrader()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::AFX,
        ]);

    $introducerUser = User::factory()->active()->create([
        'default_group_id' => $afxGroup->id,
    ]);

    $individual->introducerUsers()->attach($introducerUser);
    $introducerUser->groups()->attach($afxGroup);

    $initialActive = $afxGroup->active;

    app(ConfigurePartnerPortal::class)->__invoke($individual);

    $afxGroup->refresh();

    expect($afxGroup->active)->toBe($initialActive);
});

it('does nothing for an organisation with no introducer group and agreement type None', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::None,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($organisation);

    $organisation->refresh();

    expect($organisation->introducerGroup)->toBeNull();
    expect($owningBrokerGroup->partners()->count())->toBe(0);
});

it('creates a partner portal for an organisation with no introducer group and agreement type PrivatePaid', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($organisation);

    $organisation->refresh();

    expect($owningBrokerGroup->partners()->count())->toBe(1);

    $partnerPortal = $owningBrokerGroup->partners()->first();

    expect($partnerPortal)
        ->platform->toBe(Platform::IntroducerPortal)
        ->name->toBe($organisation->display_name)
        ->slug->toBe('introducer-'.Str::slug($organisation->display_name).'-for-'.Str::slug($owningBrokerGroup->name))
        ->active->toBeTrue()
        ->crm->toBeNull();

    expect($organisation->introducer_group_id)->toBe($partnerPortal->id);
});

it('creates a partner portal for an organisation with no introducer group and agreement type PrivateUnpaid', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::PrivateUnpaid,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($organisation);

    $organisation->refresh();

    expect($owningBrokerGroup->partners()->count())->toBe(1);

    $partnerPortal = $owningBrokerGroup->partners()->first();

    expect($partnerPortal)
        ->platform->toBe(Platform::IntroducerPortal)
        ->name->toBe($organisation->display_name)
        ->active->toBeTrue()
        ->crm->toBeNull();

    expect($organisation->introducer_group_id)->toBe($partnerPortal->id);
});

it('does nothing for an organisation with no introducer group and agreement type AFX', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::AFX,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($organisation);

    $organisation->refresh();

    expect($organisation->introducerGroup)->toBeNull();
    expect($owningBrokerGroup->partners()->count())->toBe(0);
});

it('disables the partner portal for an organisation with partner portal and agreement type None', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $partnerPortal = $owningBrokerGroup->partners()->forceCreate([
        'platform' => Platform::IntroducerPortal,
        'name' => 'Test Partner Portal',
        'active' => true,
        'crm' => null,
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'introducer_group_id' => $partnerPortal->id,
            'introducer_agreement_type' => IntroducerAgreementType::None,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($organisation);

    $partnerPortal->refresh();

    expect($partnerPortal->active)->toBeFalse();
});

it('enables an inactive partner portal for an organisation with agreement type PrivatePaid', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $partnerPortal = $owningBrokerGroup->partners()->forceCreate([
        'platform' => Platform::IntroducerPortal,
        'name' => 'Test Partner Portal',
        'active' => false,
        'crm' => null,
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'introducer_group_id' => $partnerPortal->id,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($organisation);

    $partnerPortal->refresh();

    expect($partnerPortal->active)->toBeTrue();
});

it('enables an inactive partner portal for an organisation with agreement type PrivateUnpaid', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $partnerPortal = $owningBrokerGroup->partners()->forceCreate([
        'platform' => Platform::IntroducerPortal,
        'name' => 'Test Partner Portal',
        'active' => false,
        'crm' => null,
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'introducer_group_id' => $partnerPortal->id,
            'introducer_agreement_type' => IntroducerAgreementType::PrivateUnpaid,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($organisation);

    $partnerPortal->refresh();

    expect($partnerPortal->active)->toBeTrue();
});

it('keeps an active partner portal enabled for an organisation with agreement type PrivatePaid', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $partnerPortal = $owningBrokerGroup->partners()->forceCreate([
        'platform' => Platform::IntroducerPortal,
        'name' => 'Test Partner Portal',
        'active' => true,
        'crm' => null,
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'introducer_group_id' => $partnerPortal->id,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    app(ConfigurePartnerPortal::class)->__invoke($organisation);

    $partnerPortal->refresh();

    expect($partnerPortal->active)->toBeTrue();
});

it('does nothing for an organisation with an AFX group', function () {
    $owningBrokerGroup = Group::factory()->nodifi()->create();

    $afxGroup = Group::factory()->afx()->create([
        'active' => true,
    ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($owningBrokerGroup)
        ->create([
            'introducer_group_id' => $afxGroup->id,
            'introducer_agreement_type' => IntroducerAgreementType::AFX,
        ]);

    $initialActive = $afxGroup->active;

    app(ConfigurePartnerPortal::class)->__invoke($organisation);

    $afxGroup->refresh();

    expect($afxGroup->active)->toBe($initialActive);
});
