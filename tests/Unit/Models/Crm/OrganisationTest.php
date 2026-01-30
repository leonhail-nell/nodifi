<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('is not an introducer when the agreement type is "None".', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::None,
        ]);

    expect($organisation)
        ->introducer_agreement_type->toBe(IntroducerAgreementType::None)
        ->isIntroducer()->toBeFalse();
});

it('is not an introducer when it is not linked to an introducer group.', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create([
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    expect($organisation)
        ->introducer_agreement_type->toBe(IntroducerAgreementType::None)
        ->isIntroducer()->toBeFalse();
});

it('is not an active introducer when it is linked to an inactive introducer group.', function () {
    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => false,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    expect($organisation)
        ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid)
        ->isIntroducer()->toBeTrue();
});

it('is an AFX referrer when it is linked to an AFX referrer group.', function () {
    $group = Group::factory()
        ->afx()
        ->create([
            'active' => true,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    expect($organisation)
        ->introducer_agreement_type->toBe(IntroducerAgreementType::AFX)
        ->isIntroducer()->toBeTrue();
});

it('is an introducer when it is linked to an active introducer group.', function () {
    $group = Group::factory()
        ->introducer()
        ->create([
            'active' => true,
        ]);

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create([
            'introducer_group_id' => $group->id,
            'introducer_agreement_type' => IntroducerAgreementType::PrivatePaid,
        ]);

    expect($organisation)
        ->introducer_agreement_type->toBe(IntroducerAgreementType::PrivatePaid)
        ->isIntroducer()->toBeTrue();
});
