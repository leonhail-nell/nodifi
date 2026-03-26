<?php

declare(strict_types=1);

use App\Crm\Actions\CreateCrmEntitiesForReferralHub;
use App\Crm\Enums\IntroducerAgreementType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\User;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->action = app(CreateCrmEntitiesForReferralHub::class);
});

it('creates organisation and individual when broker group uses new CRM and introducer group uses AFX', function () {
    $brokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create([
        'phone' => '0400000000',
        'account_name' => 'Bank Account',
        'bsb_number' => '123456',
        'account_number' => '123456789',
    ]);

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0400000001',
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
    );

    expect(Organisation::count())->toBeOne();

    expect(Organisation::first())
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->introducer_group_id->toBe($introducerGroup->id)
        ->kind_id->toBe(Kinds\Business::company()->value)
        ->abn->toBe($introducerGroup->abn)
        ->acn->toBeNull()
        ->legal_name->toBe($introducerGroup->legal_name)
        ->business_name->toBe($introducerGroup->name)
        ->phone->value()->toBe($introducerGroup->phone)
        ->introducer_agreement_type->toBe(IntroducerAgreementType::AFX)
        ->introducer_primary_email->toBe($introducerGroup->email)
        ->introducer_secondary_email->toBe($introducerUser->email)
        ->introducer_bank_account_name->toBe($introducerGroup->account_name)
        ->introducer_bank_account_bsb->toBe($introducerGroup->bsb_number)
        ->introducer_bank_account_number->toBe($introducerGroup->account_number);

    expect(Individual::count())->toBeOne();

    expect(Individual::first())
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->first_name->toBe($introducerUser->first_name)
        ->last_name->toBe($introducerUser->last_name)
        ->preferred_name->toBe($introducerUser->preferred_name)
        ->phone->value()->toBe($introducerUser->phone)
        ->email->toBe($introducerUser->email)
        ->is_sole_trader->toBeFalse();

    expect($introducerUser->refresh()->individuals)
        ->toHaveCount(1);
});

it('does not create organisation or individual when broker group does not use new CRM', function () {
    $brokerGroup = Group::factory()->mycrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
    );

    expect(Organisation::count())->toBe(0);
    expect(Individual::count())->toBe(0);
});

it('does not create a new organisation when one already exists for the introducer group', function () {
    $brokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $existingOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
    );

    expect(Organisation::count())->toBeOne();

    expect(Organisation::first())
        ->id->toBe($existingOrganisation->id)
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->introducer_group_id->toBe($introducerGroup->id);
});

it('does not create individual when one already exists in the broker group', function () {
    $brokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $existingOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $existingIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerUser->individuals()->attach($existingIndividual);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
    );

    expect(Organisation::count())->toBeOne();
    expect(Individual::count())->toBeOne();

    expect(Individual::first())
        ->id->toBe($existingIndividual->id)
        ->owning_broker_group_id->toBe($brokerGroup->id);

    expect($introducerUser->refresh()->individuals)
        ->toHaveCount(1);
});

it('creates new individual for user even if they exist in other broker groups', function () {
    $brokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $otherBrokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $otherReferralHub = ReferralHub::factory()
        ->create([
            'group_id' => $otherBrokerGroup->id,
        ]);

    $organisationInOtherGroup = Organisation::factory()
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->introducesAsGroup($introducerGroup)
        ->create();

    $individualInOtherGroup = Individual::factory()
        ->ownedByBrokerGroup($otherBrokerGroup)
        ->create();

    $introducerUser->individuals()->attach($individualInOtherGroup);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
    );

    expect(Organisation::all())
        ->toHaveCount(2)
        ->get(0)->id->toBe($organisationInOtherGroup->id)
        ->get(0)->owning_broker_group_id->toBe($otherBrokerGroup->id)
        ->get(1)->owning_broker_group_id->toBe($brokerGroup->id)
        ->get(1)->introducer_group_id->toBe($introducerGroup->id);

    expect(Individual::all())
        ->toHaveCount(2)
        ->get(0)->id->toBe($individualInOtherGroup->id)
        ->get(0)->owning_broker_group_id->toBe($otherBrokerGroup->id)
        ->get(1)->owning_broker_group_id->toBe($brokerGroup->id);

    expect($introducerUser->refresh()->individuals)
        ->toHaveCount(2);
});

it('updates organisation when one with same ABN exists but not linked to introducer group', function () {
    $brokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create([
        'abn' => '11111111111',
    ]);

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $existingOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'abn' => '11111111111',
            'introducer_group_id' => null,
        ]);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
    );

    expect(Organisation::count())->toBeOne();

    expect(Organisation::first())
        ->id->toBe($existingOrganisation->id)
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->introducer_group_id->toBe($introducerGroup->id)
        ->introducer_agreement_type->toBe(IntroducerAgreementType::AFX)
        ->abn->toBe('11111111111');
});

it('does not create organisation when one with same ABN and different introducer group already exists', function () {
    $brokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create([
        'abn' => '11111111111',
    ]);
    $otherIntroducerGroup = Group::factory()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $existingOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->introducesAsGroup($otherIntroducerGroup)
        ->create([
            'abn' => '11111111111',
        ]);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
    );

    expect(Organisation::count())->toBeOne();

    expect(Organisation::first())
        ->id->toBe($existingOrganisation->id)
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->introducer_group_id->toBe($otherIntroducerGroup->id)
        ->abn->toBe('11111111111');

    expect($introducerGroup->refresh()->introducerOrganisations)
        ->toHaveCount(0);

    expect(Individual::count())->toBe(0);
});

it('handles invalid phone numbers by setting them to null', function () {
    $brokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create([
        'phone' => 'invalid-phone',
    ]);

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => 'invalid-phone',
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
    );

    expect(Organisation::count())->toBeOne();

    expect(Organisation::first())
        ->phone->toBeNull();

    expect(Individual::count())->toBeOne();

    expect(Individual::first())
        ->phone->toBeNull();
});

it('creates organisation even when individual creation is skipped', function () {
    $brokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    // Pre-create an individual so individual creation is skipped
    $existingIndividual = Individual::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create();

    $introducerUser->individuals()->attach($existingIndividual);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
    );

    expect(Organisation::count())->toBeOne();

    expect(Organisation::first())
        ->owning_broker_group_id->toBe($brokerGroup->id)
        ->introducer_group_id->toBe($introducerGroup->id);

    expect(Individual::count())->toBeOne();
    expect(Individual::first()->id)->toBe($existingIndividual->id);
});

it('creates separate organisations for multiple broker groups', function () {
    $brokerGroup1 = Group::factory()->newcrm()->withBrokerDetails()->create();
    $brokerGroup2 = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create();

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0411111111',
        ]);

    $referralHub1 = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup1->id,
        ]);

    $referralHub2 = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup2->id,
        ]);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub1,
    );

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub2,
    );

    expect(Organisation::all())
        ->toHaveCount(2)
        ->get(0)->owning_broker_group_id->toBe($brokerGroup1->id)
        ->get(0)->introducer_group_id->toBe($introducerGroup->id)
        ->get(1)->owning_broker_group_id->toBe($brokerGroup2->id)
        ->get(1)->introducer_group_id->toBe($introducerGroup->id);

    expect(Individual::all())
        ->toHaveCount(2)
        ->get(0)->owning_broker_group_id->toBe($brokerGroup1->id)
        ->get(1)->owning_broker_group_id->toBe($brokerGroup2->id);

    expect($introducerUser->refresh()->individuals)
        ->toHaveCount(2);
});

it('sets owning user on created organisation and individual when owner is provided', function () {
    $brokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create([
        'phone' => '0400000000',
    ]);

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0400000001',
        ]);

    $owner = User::factory()
        ->grouped($brokerGroup)
        ->create([
            'default_group_id' => $brokerGroup->id,
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
        owner: $owner,
    );

    expect(Organisation::count())->toBeOne();
    expect(Organisation::first())
        ->owning_user_id->toBe($owner->id)
        ->owning_broker_group_id->toBe($brokerGroup->id);

    expect(Individual::count())->toBeOne();
    expect(Individual::first())
        ->owning_user_id->toBe($owner->id)
        ->owning_broker_group_id->toBe($brokerGroup->id);
});

it('does not set owning user on created entities when owner is not provided', function () {
    $brokerGroup = Group::factory()->newcrm()->withBrokerDetails()->create();
    $introducerGroup = Group::factory()->afx()->withBrokerDetails()->create([
        'phone' => '0400000000',
    ]);

    $introducerUser = User::factory()
        ->grouped($introducerGroup)
        ->create([
            'default_group_id' => $introducerGroup->id,
            'phone' => '0400000001',
        ]);

    $referralHub = ReferralHub::factory()
        ->create([
            'group_id' => $brokerGroup->id,
        ]);

    $this->action->__invoke(
        referrer: $introducerUser,
        referralHub: $referralHub,
    );

    expect(Organisation::count())->toBeOne();
    expect(Organisation::first())
        ->owning_user_id->toBeNull()
        ->owning_broker_group_id->toBe($brokerGroup->id);

    expect(Individual::count())->toBeOne();
    expect(Individual::first())
        ->owning_user_id->toBeNull()
        ->owning_broker_group_id->toBe($brokerGroup->id);
});
