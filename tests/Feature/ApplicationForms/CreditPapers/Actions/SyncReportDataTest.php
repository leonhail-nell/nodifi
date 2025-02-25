<?php

declare(strict_types=1);

use App\ApplicationForms\CreditPapers\Actions\SyncReportData;
use App\Data\CreditPapers\BrokerContactDetailsData;
use App\Data\CreditPapers\BusinessStructureTreeData;
use App\Data\CreditPapers\BusinessStructureTreeNodeData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\PartTree\PartTree;
use App\User;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Carbon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->seed(CommercialLendingSeeder::class);

    $this->application = Application::first();

    $this->paper = $this->application->creditPapers->first();

    $this->action = app(SyncReportData::class);
});

it('syncs when data is added or removed', function () {
    expect($this->paper->report_data)
        ->businessDetails->toHaveCount(4)
        ->personDetails->toHaveCount(4)
        ->businessFeasibilities->toHaveCount(1)
        ->businessFeasibilities->first()->calculators->toHaveCount(2)
        ->personFeasibilities->toHaveCount(1)
        ->personFeasibilities->first()->calculators->toHaveCount(1);

    // Add a business to the role tree.
    AddApplicationPart::make($this->application)
        ->add($newBusiness = Business::factory()
            ->for($this->application)
            ->create()
        )
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();

    // Add a person to the role tree.
    AddApplicationPart::make($this->application)
        ->add($newPerson = Person::factory()
            ->for($this->application)
            ->create()
        )
        ->toLoan()
        ->as(Part::keyContact())
        ->save();

    // Add a calculator to a business with calculators.
    $this->application->businesses->first()->calculators()->save($newBusinessCalc = Calculator::factory()->create());

    // Add a calculator to a person with calculators.
    $this->application->people->first()->calculators()->save($newPersonCalc = Calculator::factory()->create());

    // Add a calculator to a business without a calculator.
    $newBusiness->calculators()->save(Calculator::factory()->create());

    // Add a calculator to a person without a calculator.
    $newPerson->calculators()->save(Calculator::factory()->create());

    expect($this->action->__invoke($this->paper)->report_data)
        ->businessDetails->toHaveCount(5)
        ->personDetails->toHaveCount(5)
        ->businessFeasibilities->toHaveCount(2)
        ->businessFeasibilities->first()->calculators->toHaveCount(3)
        ->businessFeasibilities->last()->calculators->toHaveCount(1)
        ->personFeasibilities->toHaveCount(2)
        ->personFeasibilities->first()->calculators->toHaveCount(2)
        ->personFeasibilities->last()->calculators->toHaveCount(1);

    // Remove a business calculator.
    $newBusinessCalc->delete();

    // Remove a person calculator.
    $newPersonCalc->delete();

    // Remove a business from the role tree.
    $newBusiness->parentParts->first()->delete();

    // Remove a person from the role tree.
    $newPerson->parentParts->first()->delete();

    expect($this->action->__invoke($this->paper)->report_data)
        ->businessDetails->toHaveCount(4)
        ->personDetails->toHaveCount(4)
        ->businessFeasibilities->toHaveCount(1)
        ->businessFeasibilities->first()->calculators->toHaveCount(2)
        ->personFeasibilities->toHaveCount(1)
        ->personFeasibilities->first()->calculators->toHaveCount(1);
});

it('handles when no report data is present', function () {
    $this->paper->update([
        'report_data' => null,
    ]);

    expect($this->action->__invoke($this->paper)->report_data)
        ->businessDetails->toHaveCount(4)
        ->personDetails->toHaveCount(4)
        ->businessFeasibilities->toHaveCount(1)
        ->businessFeasibilities->first()->calculators->toHaveCount(2)
        ->personFeasibilities->toHaveCount(1)
        ->personFeasibilities->first()->calculators->toHaveCount(1);
});

it('merges old data into new data', function () {
    $reportData = $this->paper->report_data;

    $reportData->businessDetails[0]->details = true;
    $reportData->personDetails[0]->personalDetails = true;
    $reportData->proposedScenario->servicing = true;
    $reportData->businessFeasibilities[0]->calculators[0]->enabled = true;
    $reportData->personFeasibilities[0]->calculators[0]->enabled = true;

    $this->paper->update([
        'report_data' => $reportData,
    ]);

    expect($this->action->__invoke($this->paper)->report_data)
        ->businessDetails->first()->details->toBeTrue()
        ->personDetails->first()->personalDetails->toBeTrue()
        ->proposedScenario->servicing->toBeTrue()
        ->businessFeasibilities->first()->calculators->first()->enabled->toBeTrue()
        ->personFeasibilities->first()->calculators->first()->enabled->toBeTrue();
});

it('will not sync or update the credit paper if already published', function () {
    $this->freezeTime(function (Carbon $time) {
        $this->paper->update([
            'generated_at' => $time,
        ]);

        expect($this->action->__invoke($this->paper))
            ->updated_at->timestamp->toBe($time->timestamp)
            ->and($this->paper)->isPublished()->toBeTrue();
    });

    $updatedAt = $this->paper->updated_at;

    $this->travelTo(now()->addWeek(), function () use ($updatedAt) {
        expect($this->action->__invoke($this->paper))
            ->updated_at->timestamp->toBe($updatedAt->timestamp);
    });
});

it('syncs structure data', function () {
    // Add two structures.
    $reportData = $this->paper->report_data;
    $tree = PartTree::make($this->paper->application);
    $spv = $tree->specialPurposeVehicles()->first();
    $reportData->businessStructureTree = new BusinessStructureTreeData(
        structures: BusinessStructureTreeNodeData::collection([
            new BusinessStructureTreeNodeData(
                id: $tree->primaryStructure()->id,
            ),
            new BusinessStructureTreeNodeData(
                id: $spv->id,
            ),
        ])
    );
    $this->paper->update([
        'report_data' => $reportData,
    ]);

    // Delete a structure.
    $spv->delete();
    $this->paper->application->refresh();

    // Check the sync removes the deleted structure from the config.
    expect($this->action->__invoke($this->paper)->report_data)
        ->businessStructureTree->structures->toHaveCount(3);
});

it('syncs user and groups in broker contact details', function () {
    // Change the application group.
    $group1 = Group::factory()->create();
    $group2 = Group::factory()->create();
    $this->paper->application->group()->associate($group1)->save();

    // Add a users to the group.
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $group1->users()->save($user1);

    // Add the two users to the report data, on in group, one not.
    $reportData = $this->paper->report_data;
    $reportData->brokerContactDetails = new BrokerContactDetailsData(
        group: $group2->id,
        users: [
            $user1->id,
            $user2->id,
        ]
    );
    $this->paper->update(['report_data' => $reportData]);

    // Check the sync changes the group, and remove the user not in group.
    expect($this->action->__invoke($this->paper)->report_data)
        ->brokerContactDetails->group->toBe($group1->id)
        ->brokerContactDetails->users->toEqual([
            $user1->id,
        ]);
});
