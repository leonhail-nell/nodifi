<?php

declare(strict_types=1);

use App\Lenders\Integrations\Pepper\Specifications\PepperConsumerSpecification;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('runs the specification for all consumer application structures', function (Application $application) {
    expect((new PepperConsumerSpecification($application->refresh()))->run())
        ->toBeArray()
        ->toContainOnlyInstancesOf(SpecificationMessage::class);
})->with([
    'Empty Application' => fn () => Application::factory()
        ->withLoan()
        ->create(),
    'Consumer Individual' => fn () => Application::factory()
        ->consumerIndividual()
        ->create(),
    'Consumer NBS' => fn () => Application::factory()
        ->consumerIndividualNbs()
        ->create(),
    'Consumer Joint' => fn () => Application::factory()
        ->consumerJoint()
        ->create(),
]);
