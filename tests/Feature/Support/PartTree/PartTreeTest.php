<?php

declare(strict_types=1);

namespace Tests\Feature\Support\PartTree;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPartException;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\Nodifi\Support\PartTree\Enums\CyclicDependencyStrategy;
use App\Nodifi\Support\PartTree\PartTree;
use App\Nodifi\Support\PartTree\PartTreeException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()->withLoan()->create();

    // Primary borrower.
    $applicantPart = AddApplicationPart::make($this->application)
        ->add($this->applicant = Business::factory()->companyPartner()->create())
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    $partnerTrust1Part = AddApplicationPart::make($this->application)
        ->add($partnerTrust1 = Business::factory()->trust()->create())
        ->to($this->applicant)
        ->as(Kinds\Part::partner())
        ->save();

    $partnerTrust2Part = AddApplicationPart::make($this->application)
        ->add($this->partnerTrust2 = Business::factory()->trust()->create())
        ->to($this->applicant)
        ->as(Kinds\Part::partner())
        ->save();

    $partnerIndividualPart = AddApplicationPart::make($this->application)
        ->add($partnerIndividual = Person::factory()->create())
        ->to($this->applicant)
        ->as(Kinds\Part::partner())
        ->save();

    $trusteePart = AddApplicationPart::make($this->application)
        ->add($trustee = Business::factory()->companyTrustee()->create())
        ->to($partnerTrust1)
        ->as(Kinds\Part::partner())
        ->save();

    $directorOfTrusteePart = AddApplicationPart::make($this->application)
        ->add($directorOfTrustee = Person::factory()->create())
        ->to($trustee)
        ->as(Kinds\Part::director())
        ->save();

    $director1OfPartnerTrust2Part = AddApplicationPart::make($this->application)
        ->add($director1OfPartnerTrust2 = Person::factory()->create())
        ->to($this->partnerTrust2)
        ->as(Kinds\Part::director())
        ->save();

    $director2OfPartnerTrust2Part = AddApplicationPart::make($this->application)
        ->add($director2OfPartnerTrust2 = Person::factory()->create())
        ->to($this->partnerTrust2)
        ->as(Kinds\Part::director())
        ->save();

    // Special purpose vehicles 1.
    $spv1Part = AddApplicationPart::make($this->application)
        ->add($this->spv1 = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    $partnerIndividualSpvPart = AddApplicationPart::make($this->application)
        ->add($partnerIndividual)
        ->to($this->spv1)
        ->as(Kinds\Part::trustee())
        ->save();

    // Guarantor 1.
    $guarantor1Part = AddApplicationPart::make($this->application)
        ->add($this->guarantor1 = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::guarantor())
        ->save();

    // Guarantor 1.
    $guarantor2Part = AddApplicationPart::make($this->application)
        ->add($this->guarantor2 = Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::guarantor())
        ->save();

    // Special purpose vehicle 2.
    $spv2Part = AddApplicationPart::make($this->application)
        ->add($spv2 = Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::specialPurposeVehicle())
        ->save();

    $partnerTrustSpvPart = AddApplicationPart::make($this->application)
        ->add($this->partnerTrust2)
        ->to($spv2)
        ->as(Kinds\Part::partner())
        ->save();

    // Key contact.
    $keyContactPart = AddApplicationPart::make($this->application)
        ->add($this->keyContact = Person::factory()->create())
        ->toLoan()
        ->as(Kinds\Part::keyContact())
        ->save();
});

describe(PartTree::class, function () {
    it('returns attached entities without duplicates', function () {
        expect(PartTree::make($this->application)->entities())->toHaveCount(13);
        expect(PartTree::make($this->application)->parts())->toHaveCount(15);
    });

    it('can tell if a model is in the part tree', function () {
        $tree = PartTree::make($this->application);
        expect($tree)
            ->has($this->partnerTrust2)->toBeTrue()
            ->doesntHave($this->partnerTrust2)->toBeFalse()
            ->has(Person::factory()->create())->toBeFalse()
            ->doesntHave(Person::factory()->create())->toBeTrue();
    });

    it('adds a part to the tree', function () {
        $partTree = PartTree::make($this->application);

        $partTree->add(Person::factory()->create())
            ->toLoan()
            ->as(Kinds\Part::keyContact())
            ->save();

        expect($this->application->refresh()->loan->keyContacts())
            ->toHaveCount(2);
    });

    it('removes a part from the role tree', function () {
        $partTree = PartTree::make($this->application);

        $keyContact = $this->application->loan->keyContacts()->first();

        $partTree->remove($keyContact->parentParts->first());

        expect($this->application->refresh()->loan->keyContacts())
            ->toBeEmpty();
    });

    it('cannot remove a part that is not in the tree', function () {
        PartTree::make($this->application)->remove(Part::factory()->create());
    })->throws(
        exception: PartTreeException::class,
        exceptionCode: PartTreeException::PART_NOT_IN_TREE
    );

    it('detects cyclic dependencies when adding a part', function () {
        PartTree::make($this->application)
            ->add($this->applicant)
            ->to($this->partnerTrust2)
            ->as(Kinds\Part::partner())
            ->save();
    })->throws(
        exception: AddApplicationPartException::class,
        exceptionCode: AddApplicationPartException::ADDING_CYCLIC_DEPENDENCY
    );

    it('lists people', function () {
        expect(PartTree::make($this->application)->people())
            ->toHaveCount(6)
            ->toContainOnlyInstancesOf(Person::class);
    });

    it('lists parts', function () {
        expect(PartTree::make($this->application)->parts())
            ->toHaveCount(15)
            ->toContainOnlyInstancesOf(Part::class);
    });

    it('lists businesses', function () {
        expect(PartTree::make($this->application)->businesses())
            ->toHaveCount(7)
            ->toContainOnlyInstancesOf(Business::class);
    });

    it('throws when a cyclic dependency is encountered', function () {
        // A part attached to itself will create an infinite loop when
        // traversing the tree. We add it manually as we want to avoid
        // the cyclic dependency checks.
        $part = tap(
            Part::create([
                'priority' => 0,
            ]),
            fn (Part $part) => $this->application->parts()->save($part)
        )
            ->kind()->associate(Kinds\Part::partner())
            ->parent()->associate($this->partnerTrust2)
            ->child()->associate($this->partnerTrust2)
            ->save();

        PartTree::make($this->application)->entities();
    })->throws(
        exception: PartTreeException::class,
        exceptionCode: PartTreeException::CYCLIC_DEPENDENCY
    );

    it('detects cyclic depencencies', function () {
        expect(PartTree::make($this->application)->hasCyclicDepencency())->toBeFalse();

        // A part attached to itself will create an infinite loop when
        // traversing the tree. We add it manually as we want to avoid
        // the cyclic dependency checks.
        $part = tap(
            Part::create([
                'priority' => 0,
            ]),
            fn (Part $part) => $this->application->parts()->save($part)
        )
            ->kind()->associate(Kinds\Part::partner())
            ->parent()->associate($this->partnerTrust2)
            ->child()->associate($this->applicant)
            ->save();

        expect(PartTree::make($this->application->refresh())->hasCyclicDepencency())->toBeTrue();
    });

    it('can fetch possible applicants of a given type', function () {
        $tree = PartTree::make(test()->application);
        $entities = $tree->entities()->whereInstanceOf([
            Person::class,
            Business::class,
        ])->toArray();

        // Add a refernce to the entity tree so we can be sure it's not returned
        AddApplicationPart::make($this->application)
            ->add(Reference::create())
            ->to($this->applicant)
            ->as(Kinds\Part::referenceAccountant())
            ->save();

        expect($tree)
            ->applicants()->toMatchArray($entities) // Default is to return all Person and Business entities
            ->applicants(Reference::class)->toMatchArray($entities) // Reference is disallowed, returns default
            ->applicants([Reference::class, Person::class])->toContainOnlyInstancesOf(Person::class) // Reference is disallowed, only Person used
            ->applicants([Reference::class, Business::class])->toContainOnlyInstancesOf(Business::class) // Reference is disallowed, only Business used
            ->applicants(Person::class)->toContainOnlyInstancesOf(Person::class) // Only return Person
            ->applicants(Business::class)->toContainOnlyInstancesOf(Business::class); // Only return Business
    });
});

it('requires an application to have a loan', function () {
    $application = Application::factory()->create();

    PartTree::make($application);
})->throws(
    exception: PartTreeException::class,
    exceptionCode: PartTreeException::APPLICATION_REQUIRES_LOAN
);

it('can be created from organisations and individuals', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    expect(PartTree::make($individual))->toBeInstanceOf(PartTree::class);

    expect(PartTree::make($organisation))->toBeInstanceOf(PartTree::class);
});

it('returns the entities on the part tree without an application', function () {
    $group = Group::factory()->create();

    $individual = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    Part::create()
        ->kind()->associate(Kinds\Part::guarantor())
        ->parent()->associate($individual)
        ->child()->associate($organisation)
        ->save();

    $partTree = PartTree::make($individual);

    expect($partTree->entities())
        ->toHaveCount(1)
        ->toContainOnlyInstancesOf(Organisation::class);
});

it('fails when traversing from a non-application part to an application part', function () {
    $individual = Individual::factory()
        ->ownedByBrokerGroup()
        ->create();

    $business = Business::factory()
        ->withApplication()
        ->create();

    Part::create()
        ->kind()->associate(Kinds\Part::guarantor())
        ->parent()->associate($individual)
        ->child()->associate($business)
        ->save();

    $partTree = PartTree::make($individual);

    $partTree->entities();
})->throws(
    exception: PartTreeException::class,
    exceptionCode: PartTreeException::TRAVERSAL_BETWEEN_UNRELATED_TREES
);

it('fails when traversing from an application part to a non-application part', function () {
    $business = Business::factory()
        ->withApplication()
        ->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    Part::create()
        ->kind()->associate(Kinds\Part::guarantor())
        ->parent()->associate($business)
        ->child()->associate($organisation)
        ->save();

    $partTree = PartTree::make($business);

    $partTree->entities();
})->throws(
    exception: PartTreeException::class,
    exceptionCode: PartTreeException::TRAVERSAL_BETWEEN_UNRELATED_TREES
);

it('fails when traversing to a node with a different owning broker group', function () {
    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $organisation2 = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    Part::create()
        ->kind()->associate(Kinds\Part::guarantor())
        ->parent()->associate($organisation1)
        ->child()->associate($organisation2)
        ->save();

    $partTree = PartTree::make($organisation1);

    $partTree->entities();
})->throws(
    exception: PartTreeException::class,
    exceptionCode: PartTreeException::TRAVERSAL_BETWEEN_UNRELATED_TREES
);

it('handles nodes with no child parts', function () {
    $person = Person::factory()
        ->withApplication()
        ->create();

    $partTree = PartTree::make($person);

    expect($partTree->entities())->toHaveCount(0);
    expect($partTree->parts())->toHaveCount(0);
});

it('prioritises parts', function () {
    $group = Group::factory()->create();

    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($group)
        ->create();

    $individual1 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create(['id' => 1]);

    $individual2 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create(['id' => 2]);

    $individual3 = Individual::factory()
        ->ownedByBrokerGroup($group)
        ->create(['id' => 3]);

    Part::create(['priority' => null])
        ->kind()->associate(Kinds\Part::guarantor())
        ->parent()->associate($organisation)
        ->child()->associate($individual1)
        ->save();

    Part::create(['priority' => '2'])
        ->kind()->associate(Kinds\Part::guarantor())
        ->parent()->associate($organisation)
        ->child()->associate($individual2)
        ->save();

    Part::create(['priority' => '1'])
        ->kind()->associate(Kinds\Part::guarantor())
        ->parent()->associate($organisation)
        ->child()->associate($individual3)
        ->save();

    $partTree = PartTree::make($organisation);

    expect($partTree->entities())
        ->toHaveCount(3)
        ->toContainOnlyInstancesOf(Individual::class)
        ->get(0)->id->toBe($individual3->id)
        ->get(1)->id->toBe($individual2->id)
        ->get(2)->id->toBe($individual1->id);
});

it('stops when a cyclic dependency is detected', function () {
    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $part = AddCrmPart::make($organisation1->owningBrokerGroup)
        ->add($organisation1)
        ->to($organisation1)
        ->as(Kinds\Part::guarantor())
        ->save();

    $edges = PartTree::make($organisation1)
        ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Stop)
        ->parts();

    expect($edges)
        ->toHaveCount(1)
        ->get(0)->id->toBe($part->id)
        ->get(0)->parent_partable_id->toBe($organisation1->id)
        ->get(0)->child_partable_id->toBe($organisation1->id);
});

it('stops when a deep cyclic dependency is detected', function () {
    $group = Group::factory()->create();

    $organisation1 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation2 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation3 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation4 = Organisation::factory()->ownedByBrokerGroup($group)->create();

    AddCrmPart::make($group)
        ->add($organisation2)
        ->to($organisation1)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($organisation3)
        ->to($organisation2)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($organisation4)
        ->to($organisation3)
        ->as(Kinds\Part::guarantor())
        ->save();

    // Close the circle by linking org 4 back to org 1.
    AddCrmPart::make($group)
        ->add($organisation1)
        ->to($organisation4)
        ->as(Kinds\Part::guarantor())
        ->save();

    $edges = PartTree::make($organisation1)
        ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Stop)
        ->parts();

    expect($edges)
        ->toHaveCount(4);
});

it('continues when a cyclic dependency is detected', function () {
    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    $part = AddCrmPart::make($organisation1->owningBrokerGroup)
        ->add($organisation1)
        ->to($organisation1)
        ->as(Kinds\Part::guarantor())
        ->save();

    $edges = PartTree::make($organisation1)
        ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Continue, 4)
        ->parts();

    expect($edges)
        ->toHaveCount(1) // This is "1" as we return unique graph edges.
        ->get(0)->id->toBe($part->id)
        ->get(0)->parent_partable_id->toBe($organisation1->id)
        ->get(0)->child_partable_id->toBe($organisation1->id);
});

it('continues when a deep cyclic dependency is detected', function () {
    $group = Group::factory()->create();

    $organisation1 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation2 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation3 = Organisation::factory()->ownedByBrokerGroup($group)->create();
    $organisation4 = Organisation::factory()->ownedByBrokerGroup($group)->create();

    AddCrmPart::make($group)
        ->add($organisation2)
        ->to($organisation1)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($organisation3)
        ->to($organisation2)
        ->as(Kinds\Part::guarantor())
        ->save();

    AddCrmPart::make($group)
        ->add($organisation4)
        ->to($organisation3)
        ->as(Kinds\Part::guarantor())
        ->save();

    $edges = PartTree::make($organisation1)
        ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Continue, 3)
        ->parts();

    expect($edges)->toHaveCount(3);

    $edges = PartTree::make($organisation1)
        ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Continue, 4)
        ->parts();

    expect($edges)->toHaveCount(3);

    $edges = PartTree::make($organisation1)
        ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Continue, 2)
        ->parts();

    expect($edges)->toHaveCount(2);
});

it('requires a depth when cyclic dependencies are allowed', function () {
    $organisation1 = Organisation::factory()
        ->ownedByBrokerGroup()
        ->create();

    PartTree::make($organisation1)
        ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Continue)
        ->parts();
})->throws(
    exception: PartTreeException::class,
    exceptionCode: PartTreeException::DEPTH_IS_REQUIRED,
);
