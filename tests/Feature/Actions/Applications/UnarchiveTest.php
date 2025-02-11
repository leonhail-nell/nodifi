<?php

declare(strict_types=1);

use App\Actions\Applications\Unarchive;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('unarchives an application', function () {
    $application = Application::factory()->draft()->archived()->create();

    Unarchive::make()->__invoke($application);

    expect($application->refresh()->archived_at)->toBeNull();
});

it('doesnt unarchive a scenario', function () {
    $this->expectException(ApplicationException::class);
    $this->expectExceptionCode(3);

    $application = Application::factory()->scenario()->create();

    Unarchive::make()->__invoke($application);
});

it('doesnt unarchive an already archived application', function () {
    $this->expectException(ApplicationException::class);
    $this->expectExceptionCode(4);

    $application = Application::factory()->create();

    Unarchive::make()->__invoke($application);
});
