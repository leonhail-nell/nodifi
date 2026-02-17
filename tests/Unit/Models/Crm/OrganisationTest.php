<?php

declare(strict_types=1);

use App\Crm\Enums\IntroducerAgreementType;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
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

it('returns no primary contacts when the organisation has no child parts', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    expect($organisation->primary_contacts)
        ->toBeEmpty();
});

it('returns individuals linked as primary contacts', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    AddCrmPart::make($organisation->owningBrokerGroup)
        ->add($individual)
        ->to($organisation)
        ->as(PartKind::keyContact())
        ->withPriority(1)
        ->save();

    expect($organisation->primary_contacts)
        ->toHaveCount(1)
        ->first()->toBeInstanceOf(Individual::class)
        ->first()->id->toBe($individual->id);
});

it('excludes parts that are not key contacts', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    AddCrmPart::make($organisation->owningBrokerGroup)
        ->add($individual)
        ->to($organisation)
        ->as(PartKind::director())
        ->save();

    expect($organisation->primary_contacts)
        ->toBeEmpty();
});

it('excludes key contact parts where the child is not an individual', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $childOrganisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    AddCrmPart::make($organisation->owningBrokerGroup)
        ->add($childOrganisation)
        ->to($organisation)
        ->as(PartKind::keyContact())
        ->withPriority(1)
        ->save();

    expect($organisation->primary_contacts)
        ->toBeEmpty();
});

it('returns multiple primary contacts', function () {
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $individualA = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    $individualB = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    AddCrmPart::make($organisation->owningBrokerGroup)
        ->add($individualA)
        ->to($organisation)
        ->as(PartKind::keyContact())
        ->withPriority(1)
        ->save();

    AddCrmPart::make($organisation->owningBrokerGroup)
        ->add($individualB)
        ->to($organisation)
        ->as(PartKind::keyContact())
        ->withPriority(1)
        ->save();

    expect($organisation->primary_contacts)
        ->toHaveCount(2)
        ->each->toBeInstanceOf(Individual::class);
});
