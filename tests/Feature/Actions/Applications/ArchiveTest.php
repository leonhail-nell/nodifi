<?php

declare(strict_types=1);

use App\Actions\Applications\Archive;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MocksSnowflakes::class,
)->group('Applications');

beforeEach(function () {
    $this->travelTo('2018-06-24 11:59:59');

    $this->beforeApplicationDestroyed(fn () => $this->travelBack());
});

it('archives an application', function () {
    $application = Application::factory()->draft()->create();

    Archive::make()->__invoke($application);

    expect($application->refresh()->archived_at)->toEqual(Date::now());
});

it('doesnt archive a scenario', function () {
    $this->expectException(ApplicationException::class);
    $this->expectExceptionCode(1);

    $application = Application::factory()->scenario()->create();

    Archive::make()->__invoke($application);
});

it('doesnt set archived at on a scenario', function () {
    $application = Application::factory()->scenario()->create();

    try {
        Archive::make()->__invoke($application);
    } catch (Throwable $e) {
    }

    expect($application->refresh()->archived_at)->toBeNull();
});

it('doesnt archive an already archived application', function () {
    $this->expectException(ApplicationException::class);
    $this->expectExceptionCode(2);

    $application = Application::factory()->archived()->create();

    Archive::make()->__invoke($application);
});
