<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Data\Responses;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\ApplicationForms\RoleTree\Data\Responses\RoleTreeData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Database\Eloquent\Model;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

describe(RoleTreeData::class, function () {
    it('creates a tree structure from the crazy part tree structure', function () {
        $application = Application::factory()->withLoan()->create();

        // Primary borrower.
        $applicantPart = AddApplicationPart::make($application)
            ->add($applicant = Business::factory()->companyPartner()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        $partnerTrust1Part = AddApplicationPart::make($application)
            ->add($partnerTrust1 = Business::factory()->trust()->create())
            ->to($applicant)
            ->as(Kinds\Part::partner())
            ->save();

        $partnerTrust2Part = AddApplicationPart::make($application)
            ->add($partnerTrust2 = Business::factory()->trust()->create())
            ->to($applicant)
            ->as(Kinds\Part::partner())
            ->save();

        $partnerIndividualPart = AddApplicationPart::make($application)
            ->add($partnerIndividual = Person::factory()->create())
            ->to($applicant)
            ->as(Kinds\Part::partner())
            ->save();

        $trusteePart = AddApplicationPart::make($application)
            ->add($trustee = Business::factory()->companyTrustee()->create())
            ->to($partnerTrust1)
            ->as(Kinds\Part::partner())
            ->save();

        $directorOfTrusteePart = AddApplicationPart::make($application)
            ->add($directorOfTrustee = Person::factory()->create())
            ->to($trustee)
            ->as(Kinds\Part::director())
            ->save();

        $director1OfPartnerTrust2Part = AddApplicationPart::make($application)
            ->add($director1OfPartnerTrust2 = Person::factory()->create())
            ->to($partnerTrust2)
            ->as(Kinds\Part::director())
            ->save();

        $director2OfPartnerTrust2Part = AddApplicationPart::make($application)
            ->add($director2OfPartnerTrust2 = Person::factory()->create())
            ->to($partnerTrust2)
            ->as(Kinds\Part::director())
            ->save();

        // Special purpose vehicles 1.
        $spv1Part = AddApplicationPart::make($application)
            ->add($spv1 = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        $partnerIndividualSpvPart = AddApplicationPart::make($application)
            ->add($partnerIndividual)
            ->to($spv1)
            ->as(Kinds\Part::trustee())
            ->save();

        // Special purpose vehicle 2.
        $spv2Part = AddApplicationPart::make($application)
            ->add($spv2 = Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        $partnerTrustSpvPart = AddApplicationPart::make($application)
            ->add($partnerTrust2)
            ->to($spv2)
            ->as(Kinds\Part::partner())
            ->save();

        // Key contact.
        AddApplicationPart::make($application)
            ->add(Person::factory()->create())
            ->toLoan()
            ->as(Kinds\Part::keyContact())
            ->save();

        $roleTree = RoleTreeData::from($application);

        // Navigate the tree in a flat way to ensure it was build correctly.
        expect($roleTree->structures)->toHaveCount(3);

        // Primary borrower.
        expectNodeToBe($roleTree->structures[0], $applicantPart, $applicant);

        // First level.
        expect($roleTree->structures[0]->children)->toHaveCount(3);
        expectNodeToBe($roleTree->structures[0]->children[0], $partnerTrust1Part, $partnerTrust1);
        expectNodeToBe($roleTree->structures[0]->children[1], $partnerTrust2Part, $partnerTrust2);
        expectNodeToBe($roleTree->structures[0]->children[2], $partnerIndividualPart, $partnerIndividual);

        // First child.
        expect($roleTree->structures[0]->children[0]->children)->toHaveCount(1);
        expectNodeToBe($roleTree->structures[0]->children[0]->children[0], $trusteePart, $trustee);
        expect($roleTree->structures[0]->children[0]->children[0]->children)->toHaveCount(1);
        expectNodeToBe($roleTree->structures[0]->children[0]->children[0]->children[0], $directorOfTrusteePart, $directorOfTrustee);
        expect($roleTree->structures[0]->children[0]->children[0]->children[0]->children)->toHaveCount(0);

        // Second child.
        expect($roleTree->structures[0]->children[1]->children)->toHaveCount(2);
        expectNodeToBe($roleTree->structures[0]->children[1]->children[0], $director1OfPartnerTrust2Part, $director1OfPartnerTrust2);
        expectNodeToBe($roleTree->structures[0]->children[1]->children[1], $director2OfPartnerTrust2Part, $director2OfPartnerTrust2);
        expect($roleTree->structures[0]->children[1]->children[0]->children)->toHaveCount(0);
        expect($roleTree->structures[0]->children[1]->children[1]->children)->toHaveCount(0);

        // Third child.
        expect($roleTree->structures[0]->children[2]->children)->toHaveCount(0);

        // SPV 1.
        expectNodeToBe($roleTree->structures[1], $spv1Part, $spv1);
        expect($roleTree->structures[1]->children)->toHaveCount(1);
        expectNodeToBe($roleTree->structures[1]->children[0], $partnerIndividualSpvPart, $partnerIndividual);

        // SPV 2.
        expectNodeToBe($roleTree->structures[2], $spv2Part, $spv2);
        expect($roleTree->structures[2]->children)->toHaveCount(1);
        expectNodeToBe($roleTree->structures[2]->children[0], $partnerTrustSpvPart, $partnerTrust2);
    });

    it('explodes when it encounters a part that shouldnt be there', function () {
        $application = Application::factory()->withLoan()->create();

        AddApplicationPart::make($application)
            ->add($applicant = Business::factory()->companyPartner()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        AddApplicationPart::make($application)
            ->add(Reference::factory()->create())
            ->to($applicant)
            ->as(Kinds\Part::referencePersonal())
            ->save();

        RoleTreeData::from($application);
    })->expectExceptionMessage('Unsupported part in role tree: App\Models\Application\Reference.');

    it('handles null structure', function () {
        $application = Application::factory()->withLoan()->create();

        expect(RoleTreeData::from($application)->structures)->toHaveCount(0);
    });

    it('returns financial scorecard calculator id for a consolidated group', function () {
        $application = Application::factory()->withLoan()->create();

        AddApplicationPart::make($application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        $part = AddApplicationPart::make($application)
            ->add(Business::factory()->trust()->create())
            ->asPrimaryApplicant()
            ->toLoan()
            ->save();

        $calculator = Calculator::factory()->financialScorecard()->for($application)->create();

        $part->metadata->consolidatedGroupName = 'Some Consolidation Happening';
        $part->save();

        expect(RoleTreeData::from($application))
            ->hasConsolidatedGroup->toBeTrue()
            ->consolidatedGroupName->toBe('Some Consolidation Happening')
            ->financialScorecardId->toBe($calculator->id);
    });

    it('returns blank financial scorecard calculator id for a consolidated group if no financial scorecard', function () {
        $application = Application::factory()->withLoan()->create();

        AddApplicationPart::make($application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::specialPurposeVehicle())
            ->save();

        $part = AddApplicationPart::make($application)
            ->add(Business::factory()->trust()->create())
            ->asPrimaryApplicant()
            ->toLoan()
            ->save();

        Calculator::factory()->for($application)->create();

        $part->metadata->consolidatedGroupName = 'Some Consolidation Happening';
        $part->save();

        expect(RoleTreeData::from($application))
            ->hasConsolidatedGroup->toBeTrue()
            ->consolidatedGroupName->toBe('Some Consolidation Happening')
            ->financialScorecardId->toBe('');
    });

    it('returns blank financial scorecard calculator id if no consolidated group', function () {
        $application = Application::factory()->withLoan()->create();

        AddApplicationPart::make($application)
            ->add(Business::factory()->trust()->create())
            ->asPrimaryApplicant()
            ->toLoan()
            ->save();

        Calculator::factory()->financialScorecard()->for($application)->create();

        expect(RoleTreeData::from($application))
            ->hasConsolidatedGroup->toBeFalse()
            ->consolidatedGroupName->toBe('')
            ->financialScorecardId->toBe('');
    });
});

function expectNodeToBe(NodeData $node, Part $part, Model $model)
{
    expect($node)
        ->id->toBe((string) $part->id)
        ->kind->id->toBe($part->kind->id)
        ->entity->id->toBe($model->id)
        ->entity->kind->id->toBe($model->kind->id)
        ->entity->parentKind->id->toBe($model->kind->parent->id);
}
