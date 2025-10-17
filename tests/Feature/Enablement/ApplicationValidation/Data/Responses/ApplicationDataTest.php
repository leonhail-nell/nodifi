<?php

declare(strict_types=1);

use App\Enablement\ApplicationValidation\Data\Responses\ApplicationData;
use App\Enablement\ApplicationValidation\Enums\Location;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Data\SpecificationMessageEntity;
use App\Nodifi\Support\Specifications\Data\SpecificationResult;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns the amount of validation issues present in the result', function () {
    $application = Application::factory()->create();

    $result = SpecificationResult::fail([
        new SpecificationMessage('TestSpecification', 'Message 1', ''),
        new SpecificationMessage('TestSpecification', 'Message 2', ''),
        new SpecificationMessage('TestSpecification', 'Message 3', ''),
        // "Info" messages are not issues.
        (new SpecificationMessage('TestSpecification', 'Message 4', ''))->info(),
    ]);

    expect(ApplicationData::fromSpecificationResult(
        $application,
        $result,
    ))
        ->validationIssues->toBe(3)
        ->locations->toHaveCount(1);
});

it('groups by location, primary, and secondary group', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $person = $application->primaryApplicant();

    $income = $application->primaryApplicant()->incomes->first();

    $income->update([
        'job_title' => 'Bug Wrangler',
        'employer_name' => 'Foo Company',
    ]);

    $result = SpecificationResult::fail([
        new SpecificationMessage(
            specification: 'TestSpecification',
            name: 'Message 1',
            message: 'Test message 1.',
            entity: SpecificationMessageEntity::fromModel($person),
        ),
        new SpecificationMessage(
            specification: 'TestSpecification',
            name: 'Message 2',
            message: 'Test message 2.',
            entity: SpecificationMessageEntity::fromModel($income),
        ),
    ]);

    expect(ApplicationData::fromSpecificationResult(
        $application,
        $result,
    ))
        ->validationIssues->toBe(2)
        ->locations->toHaveCount(2)
        ->locations->{0}->location->toBe(Location::People)
        ->locations->{0}->sections->toHaveCount(1)
        ->locations->{0}->sections->{0}->title->toBe($person->display_name)
        ->locations->{0}->sections->{0}->requiredData->toBeEmpty()
        ->locations->{0}->sections->{0}->messages->toHaveCount(1)
        ->locations->{0}->sections->{0}->messages->{0}->name->toBe('Message 1')
        ->locations->{0}->sections->{0}->messages->{0}->message->toBe('Test message 1.')
        ->locations->{0}->sections->{0}->messages->{0}->isFailure->toBeTrue()
        ->locations->{0}->sections->{0}->sections->toHaveCount(0)
        ->locations->{1}->sections->toHaveCount(1)
        ->locations->{1}->sections->{0}->title->toBe($person->display_name)
        ->locations->{1}->sections->{0}->requiredData->toBeEmpty()
        ->locations->{1}->sections->{0}->messages->toHaveCount(0)
        ->locations->{1}->sections->{0}->sections->toHaveCount(1)
        ->locations->{1}->sections->{0}->sections->{0}->title->toBe('Bug Wrangler - Foo Company')
        ->locations->{1}->sections->{0}->sections->{0}->requiredData->toBeEmpty()
        ->locations->{1}->sections->{0}->sections->{0}->messages->toHaveCount(1)
        ->locations->{1}->sections->{0}->sections->{0}->messages->{0}->name->toBe('Message 2')
        ->locations->{1}->sections->{0}->sections->{0}->messages->{0}->message->toBe('Test message 2.')
        ->locations->{1}->sections->{0}->sections->{0}->messages->{0}->isFailure->toBeTrue()
        ->locations->{1}->location->toBe(Location::Income);
});

it('separates required data from messages', function () {
    $application = Application::factory()->create();

    $result = SpecificationResult::fail([
        new SpecificationMessage(
            specification: 'TestSpecification',
            name: 'Message 1',
            message: 'Test message 1.',
            isMissing: true,
        ),
        new SpecificationMessage(
            specification: 'TestSpecification',
            name: 'Message 2',
            message: 'Test message 2.',
            isMissing: false,
        ),
    ]);

    expect(ApplicationData::fromSpecificationResult(
        $application,
        $result,
    ))
        ->validationIssues->toBe(2)
        ->locations->toHaveCount(1)
        ->locations->{0}->sections->{0}->requiredData->toHaveCount(1)
        ->locations->{0}->sections->{0}->messages->toHaveCount(1);
});
