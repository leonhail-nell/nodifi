<?php

declare(strict_types=1);

use App\Enablement\ApplicationValidation\Enums\Location;
use App\Enablement\ApplicationValidation\Support\ValidationGroups;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Employment;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Models\Application\Reference;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Data\SpecificationMessageEntity;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('maps Income entity type to correct location', function () {
    $application = Application::factory()->create();
    $income = Income::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($income)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::Income);
});

it('maps Employment entity type to correct location', function () {
    $application = Application::factory()->create();
    $employment = Employment::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($employment)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::Income);
});

it('maps Expense entity type to correct location', function () {
    $application = Application::factory()->create();
    $expense = Expense::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($expense)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::Expenses);
});

it('maps Asset entity type to correct location', function () {
    $application = Application::factory()->create();
    $asset = Asset::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($asset)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::AssetsAndLiabilities);
});

it('maps Liability entity type to correct location', function () {
    $application = Application::factory()->create();
    $liability = Liability::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($liability)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::AssetsAndLiabilities);
});

it('maps Purchase entity type to correct location', function () {
    $application = Application::factory()->create();
    $purchase = Purchase::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($purchase)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::Purchases);
});

it('maps Application entity type to correct location', function () {
    $application = Application::factory()->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($application)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::LoanDetails);
});

it('maps Loan entity type to correct location', function () {
    $application = Application::factory()->create();
    $loan = Loan::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($loan)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::LoanDetails);
});

it('maps Occupancy entity type to correct location', function () {
    $application = Application::factory()->create();
    $occupancy = Occupancy::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($occupancy)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::People);
});

it('maps Address entity type to correct location', function () {
    $application = Application::factory()->create();
    $address = Address::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($address)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::People);
});

it('maps Person entity type to correct location', function () {
    $application = Application::factory()->create();
    $person = Person::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($person)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::People);
});

it('maps Reference entity type to correct location', function () {
    $application = Application::factory()->create();
    $reference = Reference::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($reference)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::References);
});

it('maps unknown entity type to Other location', function () {
    $application = Application::factory()->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: new SpecificationMessageEntity(
            type: 'UnknownClass',
            id: '1'
        )
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->location())->toBe(Location::Other);
});

it('maps Application entity to Requirements primary group', function () {
    $application = Application::factory()->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($application)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->primaryGroup())->toBe(ValidationGroups::PRIMARY_GROUP_FOR_LOAN);
});

it('maps Loan entity to Requirements primary group', function () {
    $application = Application::factory()->create();
    $loan = Loan::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($loan)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->primaryGroup())->toBe(ValidationGroups::PRIMARY_GROUP_FOR_LOAN);
});

it('has no secondary group for an entity types', function () {
    $application = Application::factory()->create();
    $person = Person::factory()->for($application)->create();

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($person)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->secondaryGroup())->toBe('');
    expect($validationGroups->hasSecondaryGroup())->toBeFalse();
});

it('maps all groups for an entity type', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $income = $application->primaryApplicant()->incomes->first();

    $income->update([
        'job_title' => 'Bug Wrangler',
        'employer_name' => 'Foo Company',
    ]);

    $message = new SpecificationMessage(
        specification: 'TestSpecification',
        name: 'test',
        message: 'Test message',
        entity: SpecificationMessageEntity::fromModel($income)
    );

    $validationGroups = ValidationGroups::fromMessage($message, $application);

    expect($validationGroups->primaryGroup())->toBe($application->primaryApplicant()->display_name);
    expect($validationGroups->secondaryGroup())->toBe('Bug Wrangler - Foo Company');
    expect($validationGroups->hasSecondaryGroup())->toBeTrue();
});
