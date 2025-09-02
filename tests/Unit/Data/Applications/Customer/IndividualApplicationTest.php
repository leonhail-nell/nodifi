<?php

declare(strict_types=1);

use App\BankStatements\Enums\StatementPeriod;
use App\Data\Applications\Customer\IndividualApplicationData;
use App\Models\Application\Application;
use App\Models\Application\BankStatementRequest;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates the DTO from application and person', function () {
    $application = Application::factory()->consumerIndividual()->create([
        'fact_find_locked' => true,
    ]);
    $person = $application->applicants()->first()->child;

    $dto = IndividualApplicationData::fromApplicationAndPerson($application, $person);

    expect($dto)->toBeInstanceOf(IndividualApplicationData::class)
        ->and($dto->id)->toBe($application->id)
        ->and($dto->guid)->toBe($application->guid)
        ->and($dto->factFindLocked)->toBeTrue()
        ->and($dto->createdAt)->toEqual($application->created_at);
});

it('maps applicants and bank statement requests correctly', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $person = $application->applicants()->first()->child;

    BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    $dto = IndividualApplicationData::fromApplicationAndPerson($application, $person);

    expect($dto->applicants)->not->toBeEmpty()
        ->and($dto->bankStatementRequests)->not->toBeEmpty();
});

it('excludes expired and revoked bank statement requests', function () {
    $application = Application::factory()->create();
    $person = Person::factory()->create([
        'application_id' => $application->id,
    ]);

    BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]));

    BankStatementRequest::sendToIndividualOnApplication($person, $application)
        ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
        ->withIndividualSubjects(collect([$person]))
        ->revoke();

    // Expired Request
    $this->travelTo(now()->subWeeks(2), function () use ($person, $application) {
        BankStatementRequest::sendToIndividualOnApplication($person, $application)
            ->forPeriod(StatementPeriod::ThreeHundredAndSixtyFiveDays)
            ->withIndividualSubjects(collect([$person]));
    });

    $dto = IndividualApplicationData::fromApplicationAndPerson($application, $person);

    expect($dto->bankStatementRequests)->toHaveCount(1);
});
