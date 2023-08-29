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
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class AddApplicationPartTest extends TenantedTestCase
{
    private Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        $this->application = Application::factory()->withLoan()->create();
    }

    /**
     * @test
     */
    public function it_creates_a_person_on_an_application(): void
    {
        $child = Person::factory()->create();
        $part = AddApplicationPart::make($this->application)
            ->add($child)
            ->toLoan()
            ->as(Kinds\Part::partner())
            ->save();

        $this->assertPart(
            $part,
            'loans',
            $this->application->loan->id,
            'people',
            $child->id,
            Kinds\Part::partner()
        );
    }

    /**
     * @test
     */
    public function it_creates_a_business_on_an_application(): void
    {
        $child = Business::factory()->create();
        $part = AddApplicationPart::make($this->application)
            ->add($child)
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $this->assertPart(
            $part,
            'loans',
            $this->application->loan->id,
            'businesses',
            $child->id,
            Kinds\Part::applicant()
        );
    }

    /**
     * @test
     */
    public function it_creates_a_reference_on_an_application(): void
    {
        $child = Reference::factory()->create();
        $part = AddApplicationPart::make($this->application)
            ->add($child)
            ->toLoan()
            ->as(Kinds\Part::referenceBusiness())
            ->save();

        $this->assertPart(
            $part,
            'loans',
            $this->application->loan->id,
            'references',
            $child->id,
            Kinds\Part::referenceBusiness()
        );
    }

    /**
     * @test
     */
    public function it_creates_a_complex_part_tree(): void
    {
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
            $this->application->loan->childParts->first(),
            'loans',
            $this->application->loan->id,
            'businesses',
            $applicant->id,
            Kinds\Part::applicant()
        );

        $this->assertPart(
            $this->application->loan->childParts->first()->child->childParts->first(),
            'businesses',
            $applicant->id,
            'people',
            $director1->id,
            Kinds\Part::director()
        );

        $this->assertPart(
            $this->application->loan->childParts->first()->child->childParts[1],
            'businesses',
            $applicant->id,
            'people',
            $director2->id,
            Kinds\Part::director()
        );

        $this->assertPart(
            $this->application->loan->childParts->first()->child->childParts[2],
            'businesses',
            $applicant->id,
            'businesses',
            $trustee->id,
            Kinds\Part::trustee()
        );

        $this->assertPart(
            $this->application->loan->childParts->first()->child->childParts[2]->child->childParts->first(),
            'businesses',
            $trustee->id,
            'people',
            $trusteeDirector->id,
            Kinds\Part::director()
        );
    }

    /**
     * @test
     */
    public function it_adds_a_primary_applicant(): void
    {
        $applicant = Person::factory()->create();

        AddApplicationPart::make($this->application)
            ->add($applicant)
            ->toLoan()
            ->asPrimaryApplicant()
            ->save();

        $this->assertPart(
            $this->application->loan->childParts->first(),
            'loans',
            $this->application->loan->id,
            'people',
            $applicant->id,
            Kinds\Part::applicant(),
            1
        );
    }

    /**
     * @test
     */
    public function it_fails_when_no_loan_on_application(): void
    {
        $this->expectException(AddApplicationPartException::class);
        $this->expectExceptionCode(2);

        $child = Person::factory()->create();
        AddApplicationPart::make(Application::factory()->create())
            ->add($child)
            ->toLoan()
            ->as(Kinds\Part::partner())
            ->save();
    }

    /**
     * @test
     */
    public function it_fails_when_parent_is_not_in_part_tree(): void
    {
        $this->expectException(AddApplicationPartException::class);
        $this->expectExceptionCode(1);

        $child = Person::factory()->create();
        $parent = Person::factory()->create();
        AddApplicationPart::make($this->application)
            ->add($child)
            ->to($parent)
            ->as(Kinds\Part::partner())
            ->save();
    }

    /**
     * @test
     */
    public function it_can_set_the_part_priority(): void
    {
        $child = Person::factory()->create();
        $part = AddApplicationPart::make($this->application)
            ->add($child)
            ->toLoan()
            ->as(Kinds\Part::referencePersonal())
            ->withPriority(999)
            ->save();

        $this->assertPart(
            $part,
            'loans',
            $this->application->loan->id,
            'people',
            $child->id,
            Kinds\Part::referencePersonal(),
            999
        );
    }

    private function assertPart(
        Part $part,
        string $parentType,
        int $parentId,
        string $childType,
        int $childId,
        Kinds\Part $kind,
        ?int $priority = null
    ): void {
        $this->assertInstanceOf(Part::class, $part);
        $this->assertEquals($childType, $part->child_partable_type);
        $this->assertEquals($parentType, $part->parent_partable_type);
        $this->assertEquals($childId, $part->child_partable_id);
        $this->assertEquals($parentId, $part->parent_partable_id);
        $this->assertEquals($this->application->id, $part->application_id);
        $this->assertEquals($kind->value, $part->kind_id);
        $this->assertEquals($priority, $part->priority);
    }
}
