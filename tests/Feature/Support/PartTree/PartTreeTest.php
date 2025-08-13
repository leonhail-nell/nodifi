<?php

declare(strict_types=1);

namespace Tests\Feature\Support\PartTree;

use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPartException;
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

    it('can tell if an application has a consolidated group', function () {
        $this->application->loan->consolidated_group_name = 'My Consolidated Group';

        expect(PartTree::make($this->application)->hasConsolidatedGroup())->toBeTrue();
        expect(PartTree::make($this->application)->consolidatedGroupName())->toBe('My Consolidated Group');

        // A consolidated group only exists if an application has an SPV.
        $this->application
            ->loan
            ->childParts()
            ->where('kind_id', Kinds\Part::specialPurposeVehicle())
            ->delete();

        expect(PartTree::make($this->application->refresh())->hasConsolidatedGroup())->toBeFalse();
        expect(PartTree::make($this->application)->consolidatedGroupName())->toBe('');
    });

    it('can tell if an application consolidated group is configured', function () {
        $this->application->loan->consolidated_group_name = 'My Consolidated Group';

        expect(PartTree::make($this->application)->hasConsolidatedGroup())->toBeTrue();
        expect(PartTree::make($this->application)->consolidatedGroupName())->toBe('My Consolidated Group');

        // A consolidated group is configured with summarised financials.
        Calculator::factory()
            ->for($this->application)
            ->create([
                'type' => CalculatorType::FinancialScorecard,
            ]);

        expect(PartTree::make($this->application->refresh())->hasConsolidatedGroup())->toBeTrue();
        expect(PartTree::make($this->application->refresh())->hasSummarisedFinancials())->toBeTrue();
        expect(PartTree::make($this->application)->consolidatedGroupName())->toBe('My Consolidated Group');
    });

    it('adds a part to the tree', function () {
        $partTree = PartTree::make($this->application);

        $partTree->add(Person::factory()->create())
            ->toLoan()
            ->as(Kinds\Part::keyContact())
            ->save();

        expect($partTree->refresh()->keyContacts())
            ->toHaveCount(2);
    });

    it('removes a part from the role tree', function () {
        $partTree = PartTree::make($this->application);

        $keyContact = $partTree->keyContacts()->first();

        $partTree->remove($keyContact->parentParts->first());

        expect($partTree->refresh()->keyContacts())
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

    it('lists special purpose vehicles', function () {
        expect(PartTree::make($this->application)->specialPurposeVehicles())
            ->toHaveCount(2)
            ->first()->toBeInstanceOf(Part::class)
            ->first()->child->id->toBe($this->spv1->id);
    });

    it('lists guarantors', function () {
        expect(PartTree::make($this->application)->guarantors())
            ->toHaveCount(2)
            ->first()->toBeInstanceOf(Part::class)
            ->first()->child->id->toBe($this->guarantor1->id)
            ->last()->child->id->toBe($this->guarantor2->id);
    });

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

    it('retrieves the primary borrower', function () {
        expect(PartTree::make($this->application)->primaryBorrower())
            ->toBeInstanceOf(Business::class)
            ->id->toBe($this->applicant->id);
    });

    it('retrieves the primary structure', function () {
        expect(PartTree::make($this->application)->primaryStructure())
            ->toBeInstanceOf(Part::class)
            ->child->id->toBe($this->applicant->id);
    });

    it('lists key contacts', function () {
        expect(PartTree::make($this->application)->keyContacts())
            ->toHaveCount(1)
            ->toContainOnlyInstancesOf(Person::class)
            ->first()->id->toBe($this->keyContact->id);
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

    it('handles app without a primary borrower', function () {
        $application = Application::factory()->withLoan()->create();

        expect(PartTree::make($application)->primaryStructure())->toBeNull();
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
