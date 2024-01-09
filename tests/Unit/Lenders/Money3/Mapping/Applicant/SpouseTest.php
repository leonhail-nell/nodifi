<?php

declare(strict_types=1);

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Spouse;
use App\Models\Application\Application;
use App\Models\Application\Income;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Lenders', 'Lenders-Submission', 'Lenders-Money3', 'Lenders-Money3-Mapping');

it('correctly maps spouse', function () {
    $application = Application::factory()->consumerIndividualNbs()->create();

    $application->people->first->isNonBorrower()->incomes()->save(
        Income::factory()->currentPaygEmployment()->create()
    );

    expect(Spouse::fromModel($application)->toArray())->toMatchSnapshot();
});

it('returns null when application is not nbs', function () {
    $application = Application::factory()->consumerIndividual()->create();

    expect(Spouse::fromModel($application))->toBeNull();
});
