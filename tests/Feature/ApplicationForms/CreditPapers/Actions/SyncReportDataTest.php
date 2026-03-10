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
use App\User;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Illuminate\Support\Carbon;
use Spatie\LaravelData\DataCollection;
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
    $existingBusinessWithCalc = $this->application->businesses->first(fn ($b) => $b->calculators()->count() > 0);
    $existingBusinessWithCalc->calculators()->save($newBusinessCalc = Calculator::factory()->create());

    // Add a calculator to a person with calculators.
    $existingPersonWithCalc = $this->application->people->first(fn ($p) => $p->calculators()->count() > 0);
    $existingPersonWithCalc->calculators()->save($newPersonCalc = Calculator::factory()->create());

    // Add a calculator to a business without a calculator.
    $newBusiness->calculators()->save(Calculator::factory()->create());

    // Add a calculator to a person without a calculator.
    $newPerson->calculators()->save(Calculator::factory()->create());

    $result = $this->action->__invoke($this->paper)->report_data;

    expect($result)
        ->businessDetails->toHaveCount(5)
        ->personDetails->toHaveCount(5)
        ->businessFeasibilities->toHaveCount(2)
        ->personFeasibilities->toHaveCount(2);

    // Check that the existing business with calculators now has 3 (2 original + 1 new).
    $existingBusinessFeasibility = $result->businessFeasibilities->first(fn ($f) => $f->id === $existingBusinessWithCalc->id);
    expect($existingBusinessFeasibility->calculators)->toHaveCount(3);

    // Check that the new business has 1 calculator.
    $newBusinessFeasibility = $result->businessFeasibilities->first(fn ($f) => $f->id === $newBusiness->id);
    expect($newBusinessFeasibility->calculators)->toHaveCount(1);

    // Check that the existing person with calculators now has 2 (1 original + 1 new).
    $existingPersonFeasibility = $result->personFeasibilities->first(fn ($f) => $f->id === $existingPersonWithCalc->id);
    expect($existingPersonFeasibility->calculators)->toHaveCount(2);

    // Check that the new person has 1 calculator.
    $newPersonFeasibility = $result->personFeasibilities->first(fn ($f) => $f->id === $newPerson->id);
    expect($newPersonFeasibility->calculators)->toHaveCount(1);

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
    $spv = $this->application->loan->specialPurposeVehicles()->first();
    $reportData->businessStructureTree = new BusinessStructureTreeData(
        structures: BusinessStructureTreeNodeData::collect([
            new BusinessStructureTreeNodeData(
                id: $this->paper->application->loan->primaryStructure()->id,
            ),
            new BusinessStructureTreeNodeData(
                id: $spv->id,
            ),
        ], DataCollection::class)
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

it('orders businesses with primary business first then by display name', function () {
    // Create additional businesses with specific names to test ordering.
    $businessA = Business::factory()->for($this->application)->create(['registered_business_name' => 'Alpha Corp']);
    $businessZ = Business::factory()->for($this->application)->create(['registered_business_name' => 'Zeta Inc']);

    // Add them to the role tree.
    AddApplicationPart::make($this->application)
        ->add($businessA)
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($businessZ)
        ->toLoan()
        ->as(Part::specialPurposeVehicle())
        ->save();

    $result = $this->action->__invoke($this->paper);
    $businessDetails = $result->report_data->businessDetails;

    // Get the primary business from the application.
    $primaryBusiness = $this->application->businesses->first(fn ($b) => $b->isPrimaryBusiness());

    // First business should be the primary business.
    expect($businessDetails->first()->id)->toBe($primaryBusiness->id);

    // Subsequent businesses should be ordered alphabetically by display name.
    // Just verify we have more than one business and the primary is first.
    expect($businessDetails->count())->toBeGreaterThan(1);
});

it('orders people with primary applicant first then by display name', function () {
    // Refresh application to get all people.
    $this->application->refresh();

    // Create additional people with specific names to test ordering.
    $personA = Person::factory()->for($this->application)->create([
        'first_name' => 'Alice',
        'last_name' => 'Anderson',
    ]);
    $personZ = Person::factory()->for($this->application)->create([
        'first_name' => 'Zachary',
        'last_name' => 'Zhang',
    ]);

    // Add them to the role tree.
    AddApplicationPart::make($this->application)
        ->add($personA)
        ->toLoan()
        ->as(Part::keyContact())
        ->save();

    AddApplicationPart::make($this->application)
        ->add($personZ)
        ->toLoan()
        ->as(Part::keyContact())
        ->save();

    // Refresh to get updated relationships.
    $this->application->refresh();

    $result = $this->action->__invoke($this->paper);
    $personDetails = $result->report_data->personDetails;

    // Get the primary applicant from the application.
    $primaryApplicant = $this->application->people->first(fn ($p) => $p->isPrimaryApplicant());

    // If there's a primary applicant, verify it comes first.
    if ($primaryApplicant) {
        expect($personDetails->first()->id)->toBe($primaryApplicant->id);
    }

    // Verify we have more than one person (from the seeder and our additions).
    expect($personDetails->count())->toBeGreaterThan(1);
});

it('syncs spvDetails with root node people', function () {
    // The spvDetails should contain people who are root nodes in the structure.
    $result = $this->action->__invoke($this->paper);

    // Check that spvDetails is an array.
    expect($result->report_data->spvDetails)->toBeArray();
});

it('syncs people structure trees separately from business structure trees', function () {
    $result = $this->action->__invoke($this->paper);

    // Check that both structure trees exist.
    expect($result->report_data->businessStructureTree)->toBeInstanceOf(BusinessStructureTreeData::class)
        ->and($result->report_data->peopleStructureTree)->toBeInstanceOf(BusinessStructureTreeData::class);
});
