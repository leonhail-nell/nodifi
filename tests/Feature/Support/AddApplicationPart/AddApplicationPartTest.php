<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPartException;
use Tests\Concerns\AssertsApplications;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AssertsApplications::class,
)->group('Applications');

beforeEach(function () {
    $this->application = Application::factory()->withLoan()->create();
});

it('creates a person on an application', function () {
    $child = Person::factory()->create();
    $part = AddApplicationPart::make($this->application)
        ->add($child)
        ->toLoan()
        ->as(Kinds\Part::partner())
        ->save();

    $this->assertPart(
        $this->application,
        $part,
        'loans',
        $this->application->loan->id,
        'people',
        $child->id,
        Kinds\Part::partner()
    );
});

it('creates a business on an application', function () {
    $child = Business::factory()->create();
    $part = AddApplicationPart::make($this->application)
        ->add($child)
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    $this->assertPart(
        $this->application,
        $part,
        'loans',
        $this->application->loan->id,
        'businesses',
        $child->id,
        Kinds\Part::applicant()
    );
});

it('creates a reference on an application', function () {
    $child = Reference::factory()->create();
    $part = AddApplicationPart::make($this->application)
        ->add($child)
        ->toLoan()
        ->as(Kinds\Part::referenceBusiness())
        ->save();

    $this->assertPart(
        $this->application,
        $part,
        'loans',
        $this->application->loan->id,
        'references',
        $child->id,
        Kinds\Part::referenceBusiness()
    );
});

it('creates a complex part tree', function () {
    $applicant = Business::factory()->create();
    $director1 = Person::factory()->create();
    $director2 = Person::factory()->create();
    $trustee = Business::factory()->create();
    $trusteeDirector = Person::factory()->create();

    AddApplicationPart::make($this->application)
        ->add($applicant)
        ->toLoan()
        ->as(Kinds\Part::applicant())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($director1)
        ->to($applicant)
        ->as(Kinds\Part::director())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($director2)
        ->to($applicant)
        ->as(Kinds\Part::director())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($trustee)
        ->to($applicant)
        ->as(Kinds\Part::trustee())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($trusteeDirector)
        ->to($trustee)
        ->as(Kinds\Part::director())
        ->save();

    $this->assertPart(
        $this->application,
        $this->application->loan->childParts->first(),
        'loans',
        $this->application->loan->id,
        'businesses',
        $applicant->id,
        Kinds\Part::applicant()
    );

    $this->assertPart(
        $this->application,
        $this->application->loan->childParts->first()->child->childParts->first(),
        'businesses',
        $applicant->id,
        'people',
        $director1->id,
        Kinds\Part::director()
    );

    $this->assertPart(
        $this->application,
        $this->application->loan->childParts->first()->child->childParts[1],
        'businesses',
        $applicant->id,
        'people',
        $director2->id,
        Kinds\Part::director()
    );

    $this->assertPart(
        $this->application,
        $this->application->loan->childParts->first()->child->childParts[2],
        'businesses',
        $applicant->id,
        'businesses',
        $trustee->id,
        Kinds\Part::trustee()
    );

    $this->assertPart(
        $this->application,
        $this->application->loan->childParts->first()->child->childParts[2]->child->childParts->first(),
        'businesses',
        $trustee->id,
        'people',
        $trusteeDirector->id,
        Kinds\Part::director()
    );
});

it('adds a primary applicant', function () {
    $applicant = Person::factory()->create();

    AddApplicationPart::make($this->application)
        ->add($applicant)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    $this->assertPart(
        $this->application,
        $this->application->loan->childParts->first(),
        'loans',
        $this->application->loan->id,
        'people',
        $applicant->id,
        Kinds\Part::applicant(),
        1
    );
});

it('fails when no loan on application', function () {
    $this->expectException(AddApplicationPartException::class);
    $this->expectExceptionCode(2);

    $child = Person::factory()->create();
    AddApplicationPart::make(Application::factory()->create())
        ->add($child)
        ->toLoan()
        ->as(Kinds\Part::partner())
        ->save();
});

it('fails when parent is not in part tree', function () {
    $this->expectException(AddApplicationPartException::class);
    $this->expectExceptionCode(1);

    $child = Person::factory()->create();
    $parent = Person::factory()->create();
    AddApplicationPart::make($this->application)
        ->add($child)
        ->to($parent)
        ->as(Kinds\Part::partner())
        ->save();
});

it('can set the part priority', function () {
    $child = Person::factory()->create();
    $part = AddApplicationPart::make($this->application)
        ->add($child)
        ->toLoan()
        ->as(Kinds\Part::referencePersonal())
        ->withPriority(999)
        ->save();

    $this->assertPart(
        $this->application,
        $part,
        'loans',
        $this->application->loan->id,
        'people',
        $child->id,
        Kinds\Part::referencePersonal(),
        999
    );
});

it('can find the tree root when a part has multiple parents', function () {
    $parent = Person::factory()->create();
    $child = Person::factory()->create();

    $parent->parentParts()->save(Part::factory()->make());

    AddApplicationPart::make($this->application)
        ->add($parent)
        ->toLoan()
        ->as(Kinds\Part::keyContact())
        ->save();

    $part = AddApplicationPart::make($this->application)
        ->add($child)
        ->to($parent)
        ->as(Kinds\Part::referencePersonal())
        ->save();

    $this->assertPart(
        $this->application,
        $part,
        'people',
        $parent->id,
        'people',
        $child->id,
        Kinds\Part::referencePersonal(),
    );
});
