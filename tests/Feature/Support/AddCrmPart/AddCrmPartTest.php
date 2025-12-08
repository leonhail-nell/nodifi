<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\Nodifi\Support\AddCrmPart\AddCrmPartException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can create a graph from organisations and individuals', function () {
    $group = Group::factory()->create();

    $organisation1 = Organisation::factory()->ownedByBrokerGroup($group)->create();

    $organisation2 = Organisation::factory()->ownedByBrokerGroup($group)->create();

    $individual1 = Individual::factory()->ownedByBrokerGroup($group)->create();

    $individual2 = Individual::factory()->ownedByBrokerGroup($group)->create();

    AddCrmPart::make($group)
        ->add($organisation1)
        ->to($organisation2)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($organisation2)
        ->to($individual1)
        ->as(Kinds\Part::partner())
        ->save();

    AddCrmPart::make($group)
        ->add($organisation2)
        ->to($individual2)
        ->as(Kinds\Part::partner())
        ->save();

    expect($organisation2->parentParts)
        ->toHaveCount(2);

    expect($organisation2->childParts)
        ->toHaveCount(1);
});

it('fails when a parent or child have not been added', function () {
    AddCrmPart::make(Group::factory()->create())->save();
})->throws(
    exception: AddCrmPartException::class,
    exceptionCode: AddCrmPartException::UNSET_MODELS,
);

it('fails when a part has not been added', function () {
    $group = Group::factory()->create();

    $organisation1 = Organisation::factory()->ownedByBrokerGroup($group)->create();

    AddCrmPart::make($group)
        ->add($organisation1)
        ->to($organisation1)
        ->save();
})->throws(
    exception: AddCrmPartException::class,
    exceptionCode: AddCrmPartException::UNSET_MODELS,
);

it('updates the group on the models', function () {
    $group = Group::factory()->create();

    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $organisation2 = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $part = AddCrmPart::make($group)
        ->add($organisation1)
        ->to($organisation2)
        ->as(Kinds\Part::guarantor())
        ->save();

    expect($part)
        ->parent->owning_broker_group_id->toBe($group->id)
        ->child->owning_broker_group_id->toBe($group->id);
});

it('allows cyclic dependencies', function () {
    $organisation1 = Organisation::factory()->ownedByBrokerGroup()->create();

    $part = AddCrmPart::make($organisation1->owningBrokerGroup)
        ->add($organisation1)
        ->to($organisation1)
        ->as(Kinds\Part::guarantor())
        ->save();

    expect($part)
        ->child_partable_id->toBe($organisation1->id)
        ->parent_partable_id->toBe($organisation1->id);
});

it('allows deep cyclic dependencies', function () {
    $group = Group::factory()->create();

    $organisation1 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation2 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation3 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation4 = Organisation::factory()->ownedByBrokerGroup($group)->create();

    $part1 = AddCrmPart::make($group)
        ->add($organisation1)
        ->to($organisation2)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($organisation2)
        ->to($organisation3)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($organisation3)
        ->to($organisation4)
        ->as(Kinds\Part::guarantor())
        ->save();

    // Close the circle by linking org 4 back to org 1.
    $part2 = AddCrmPart::make($group)
        ->add($organisation4)
        ->to($organisation1)
        ->as(Kinds\Part::guarantor())
        ->save();

    expect($part1)
        ->child_partable_id->toBe($organisation1->id)
        ->parent_partable_id->toBe($organisation2->id);

    expect($part2)
        ->child_partable_id->toBe($organisation4->id)
        ->parent_partable_id->toBe($organisation1->id);
});

it('can add an entity structure to an organisation', function () {
    $group = Group::factory()->create();

    $wineBrothers = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $wineBrothersTrust = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $grapesCo = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $grapesPtyLtd = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $judyThompson = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $georgeRiddler = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $sallyRiddler = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $jasonThompson = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    AddCrmPart::make($group)
        ->add($jasonThompson)
        ->to($wineBrothers)
        ->as(Kinds\Part::director())
        ->save();

    AddCrmPart::make($group)
        ->add($wineBrothersTrust)
        ->to($wineBrothers)
        ->as(Kinds\Part::partner())
        ->save();

    AddCrmPart::make($group)
        ->add($grapesPtyLtd)
        ->to($wineBrothers)
        ->as(Kinds\Part::partner())
        ->save();

    AddCrmPart::make($group)
        ->add($georgeRiddler)
        ->to($grapesPtyLtd)
        ->as(Kinds\Part::director())
        ->save();

    AddCrmPart::make($group)
        ->add($sallyRiddler)
        ->to($grapesPtyLtd)
        ->as(Kinds\Part::director())
        ->save();

    AddCrmPart::make($group)
        ->add($grapesCo)
        ->to($wineBrothersTrust)
        ->as(Kinds\Part::trustee())
        ->save();

    AddCrmPart::make($group)
        ->add($judyThompson)
        ->to($grapesCo)
        ->as(Kinds\Part::director())
        ->save();

    expect($wineBrothers->refresh())
        ->childParts->toHaveCount(3)
        ->childParts->get(0)->child->id->toBe($jasonThompson->id)
        ->childParts->get(0)->kind->id->toBe((string) Kinds\Part::director())

        ->childParts->get(1)->child->id->toBe($wineBrothersTrust->id)
        ->childParts->get(1)->kind->id->toBe((string) Kinds\Part::partner())

        ->childParts->get(1)->child->childParts->toHaveCount(1)
        ->childParts->get(1)->child->childParts->get(0)->child->id->toBe($grapesCo->id)
        ->childParts->get(1)->child->childParts->get(0)->kind->id->toBe((string) Kinds\Part::trustee())

        ->childParts->get(1)->child->childParts->get(0)->child->childParts->toHaveCount(1)
        ->childParts->get(1)->child->childParts->get(0)->child->childParts->get(0)->child->id->toBe($judyThompson->id)
        ->childParts->get(1)->child->childParts->get(0)->child->childParts->get(0)->kind->id->toBe((string) Kinds\Part::director())

        ->childParts->get(2)->child->id->toBe($grapesPtyLtd->id)
        ->childParts->get(2)->kind->id->toBe((string) Kinds\Part::partner())

        ->childParts->get(2)->child->childParts->toHaveCount(2)
        ->childParts->get(2)->child->childParts->get(0)->child->id->toBe($georgeRiddler->id)
        ->childParts->get(2)->child->childParts->get(0)->kind->id->toBe((string) Kinds\Part::director())

        ->childParts->get(2)->child->childParts->get(1)->child->id->toBe($sallyRiddler->id)
        ->childParts->get(2)->child->childParts->get(1)->kind->id->toBe((string) Kinds\Part::director());
});

it('can add professional contacts to an organisation', function () {
    $group = Group::factory()->create();

    $wineBrothers = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $ultimoLaw = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $tonyUltimo = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $oliviaJohnson = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $ultimoAccounting = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $kellyUltimo = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $liamSmith = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    AddCrmPart::make($group)
        ->add($ultimoLaw)
        ->to($wineBrothers)
        ->as(Kinds\Part::solicitor())
        ->save();

    AddCrmPart::make($group)
        ->add($tonyUltimo)
        ->to($ultimoLaw)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1) // Primary contact.
        ->save();

    AddCrmPart::make($group)
        ->add($oliviaJohnson)
        ->to($ultimoLaw)
        ->as(Kinds\Part::solicitor())
        ->save();

    AddCrmPart::make($group)
        ->add($ultimoAccounting)
        ->to($wineBrothers)
        ->as(Kinds\Part::accountant())
        ->save();

    AddCrmPart::make($group)
        ->add($kellyUltimo)
        ->to($ultimoAccounting)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1) // Primary contact.
        ->save();

    AddCrmPart::make($group)
        ->add($liamSmith)
        ->to($ultimoAccounting)
        ->as(Kinds\Part::accountant())
        ->save();

    expect($wineBrothers->refresh())
        ->childParts->toHaveCount(2)
        ->childParts->get(0)->child->id->toBe($ultimoLaw->id)
        ->childParts->get(0)->kind->id->toBe((string) Kinds\Part::solicitor())

        ->childParts->get(0)->child->childParts->toHaveCount(2)
        ->childParts->get(0)->child->childParts->get(0)->child->id->toBe($tonyUltimo->id)
        ->childParts->get(0)->child->childParts->get(0)->kind->id->toBe((string) Kinds\Part::keyContact())

        ->childParts->get(0)->child->childParts->get(1)->child->id->toBe($oliviaJohnson->id)
        ->childParts->get(0)->child->childParts->get(1)->kind->id->toBe((string) Kinds\Part::solicitor())

        ->childParts->get(1)->child->id->toBe($ultimoAccounting->id)
        ->childParts->get(1)->kind->id->toBe((string) Kinds\Part::accountant())

        ->childParts->get(1)->child->childParts->toHaveCount(2)
        ->childParts->get(1)->child->childParts->get(0)->child->id->toBe($kellyUltimo->id)
        ->childParts->get(1)->child->childParts->get(0)->kind->id->toBe((string) Kinds\Part::keyContact())

        ->childParts->get(1)->child->childParts->get(1)->child->id->toBe($liamSmith->id)
        ->childParts->get(1)->child->childParts->get(1)->kind->id->toBe((string) Kinds\Part::accountant());
});

it('can add a related entities to an organisation', function () {
    $group = Group::factory()->create();

    $wineBrothers = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $ultimoAccounting = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $georgeRiddler = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $sallyRiddler = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    AddCrmPart::make($group)
        ->add($wineBrothers)
        ->to($ultimoAccounting)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($wineBrothers)
        ->to($georgeRiddler)
        ->as(Kinds\Part::accountant())
        ->save();

    AddCrmPart::make($group)
        ->add($wineBrothers)
        ->to($sallyRiddler)
        ->as(Kinds\Part::solicitor())
        ->save();

    expect($wineBrothers->refresh())
        ->parentParts->toHaveCount(3)

        ->parentParts->get(0)->parent->id->toBe($ultimoAccounting->id)
        ->parentParts->get(0)->kind->id->toBe((string) Kinds\Part::guarantor())

        ->parentParts->get(1)->parent->id->toBe($georgeRiddler->id)
        ->parentParts->get(1)->kind->id->toBe((string) Kinds\Part::accountant())

        ->parentParts->get(2)->parent->id->toBe($sallyRiddler->id)
        ->parentParts->get(2)->kind->id->toBe((string) Kinds\Part::solicitor());
});

it('can add connected organisations to an organisation', function () {
    $group = Group::factory()->create();

    $wineBrothers = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $wineBrothersTrust = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $grapesGroup = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $grapesCo = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    AddCrmPart::make($group)
        ->add($wineBrothers)
        ->to($grapesGroup)
        ->as(Kinds\Part::partner())
        ->save();

    AddCrmPart::make($group)
        ->add($wineBrothers)
        ->to($grapesCo)
        ->as(Kinds\Part::beneficialOwner())
        ->save();

    AddCrmPart::make($group)
        ->add($wineBrothers)
        ->to($wineBrothersTrust)
        ->as(Kinds\Part::trustee())
        ->save();

    expect($wineBrothers->refresh())
        ->parentParts->toHaveCount(3)

        ->parentParts->get(0)->parent->id->toBe($grapesGroup->id)
        ->parentParts->get(0)->kind->id->toBe((string) Kinds\Part::partner())

        ->parentParts->get(1)->parent->id->toBe($grapesCo->id)
        ->parentParts->get(1)->kind->id->toBe((string) Kinds\Part::beneficialOwner())

        ->parentParts->get(2)->parent->id->toBe($wineBrothersTrust->id)
        ->parentParts->get(2)->kind->id->toBe((string) Kinds\Part::trustee());
});

it('can add professional contacts to an individual', function () {
    $group = Group::factory()->create();

    $judyThompson = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $ultimoLaw = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $tonyUltimo = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $oliviaJohnson = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $ultimoAccounting = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $kellyUltimo = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $liamSmith = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    AddCrmPart::make($group)
        ->add($ultimoLaw)
        ->to($judyThompson)
        ->as(Kinds\Part::solicitor())
        ->save();

    AddCrmPart::make($group)
        ->add($tonyUltimo)
        ->to($ultimoLaw)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1) // Primary contact.
        ->save();

    AddCrmPart::make($group)
        ->add($oliviaJohnson)
        ->to($ultimoLaw)
        ->as(Kinds\Part::solicitor())
        ->save();

    AddCrmPart::make($group)
        ->add($ultimoAccounting)
        ->to($judyThompson)
        ->as(Kinds\Part::accountant())
        ->save();

    AddCrmPart::make($group)
        ->add($kellyUltimo)
        ->to($ultimoAccounting)
        ->as(Kinds\Part::keyContact())
        ->withPriority(1) // Primary contact.
        ->save();

    AddCrmPart::make($group)
        ->add($liamSmith)
        ->to($ultimoAccounting)
        ->as(Kinds\Part::accountant())
        ->save();

    expect($judyThompson->refresh())
        ->childParts->toHaveCount(2)
        ->childParts->get(0)->child->id->toBe($ultimoLaw->id)
        ->childParts->get(0)->kind->id->toBe((string) Kinds\Part::solicitor())

        ->childParts->get(0)->child->childParts->toHaveCount(2)
        ->childParts->get(0)->child->childParts->get(0)->child->id->toBe($tonyUltimo->id)
        ->childParts->get(0)->child->childParts->get(0)->kind->id->toBe((string) Kinds\Part::keyContact())

        ->childParts->get(0)->child->childParts->get(1)->child->id->toBe($oliviaJohnson->id)
        ->childParts->get(0)->child->childParts->get(1)->kind->id->toBe((string) Kinds\Part::solicitor())

        ->childParts->get(1)->child->id->toBe($ultimoAccounting->id)
        ->childParts->get(1)->kind->id->toBe((string) Kinds\Part::accountant())

        ->childParts->get(1)->child->childParts->toHaveCount(2)
        ->childParts->get(1)->child->childParts->get(0)->child->id->toBe($kellyUltimo->id)
        ->childParts->get(1)->child->childParts->get(0)->kind->id->toBe((string) Kinds\Part::keyContact())

        ->childParts->get(1)->child->childParts->get(1)->child->id->toBe($liamSmith->id)
        ->childParts->get(1)->child->childParts->get(1)->kind->id->toBe((string) Kinds\Part::accountant());
});

it('can add connected entities to an individual', function () {
    $group = Group::factory()->create();

    $judyThompson = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $wineBrothersTrust = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $grapesGroup = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $grapesCo = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    AddCrmPart::make($group)
        ->add($judyThompson)
        ->to($grapesGroup)
        ->as(Kinds\Part::partner())
        ->save();

    AddCrmPart::make($group)
        ->add($judyThompson)
        ->to($grapesCo)
        ->as(Kinds\Part::beneficialOwner())
        ->save();

    AddCrmPart::make($group)
        ->add($judyThompson)
        ->to($wineBrothersTrust)
        ->as(Kinds\Part::trustee())
        ->save();

    expect($judyThompson->refresh())
        ->parentParts->toHaveCount(3)

        ->parentParts->get(0)->parent->id->toBe($grapesGroup->id)
        ->parentParts->get(0)->kind->id->toBe((string) Kinds\Part::partner())

        ->parentParts->get(1)->parent->id->toBe($grapesCo->id)
        ->parentParts->get(1)->kind->id->toBe((string) Kinds\Part::beneficialOwner())

        ->parentParts->get(2)->parent->id->toBe($wineBrothersTrust->id)
        ->parentParts->get(2)->kind->id->toBe((string) Kinds\Part::trustee());
});

it('can add a related entity to an individual', function () {
    $group = Group::factory()->create();

    $judyThompson = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $ultimoAccounting = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $georgeRiddler = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $sallyRiddler = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    AddCrmPart::make($group)
        ->add($judyThompson)
        ->to($ultimoAccounting)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($judyThompson)
        ->to($georgeRiddler)
        ->as(Kinds\Part::accountant())
        ->save();

    AddCrmPart::make($group)
        ->add($judyThompson)
        ->to($sallyRiddler)
        ->as(Kinds\Part::solicitor())
        ->save();

    expect($judyThompson->refresh())
        ->parentParts->toHaveCount(3)

        ->parentParts->get(0)->parent->id->toBe($ultimoAccounting->id)
        ->parentParts->get(0)->kind->id->toBe((string) Kinds\Part::guarantor())

        ->parentParts->get(1)->parent->id->toBe($georgeRiddler->id)
        ->parentParts->get(1)->kind->id->toBe((string) Kinds\Part::accountant())

        ->parentParts->get(2)->parent->id->toBe($sallyRiddler->id)
        ->parentParts->get(2)->kind->id->toBe((string) Kinds\Part::solicitor());
});
