<?php

declare(strict_types=1);

use App\Enablement\Actions\CheckSubmissionErrors;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Commercial\PepperSeeder as PepperCommercialSeeder;
use Database\Seeders\Tests\Applications\Consumer\PepperSeeder as PepperConsumerSeeder;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    HasPayloads::class,
    MocksSnowflakes::class,
);

beforeEach(function () {
    $this->travelTo('2025-04-17');

    $this->seed(PepperConsumerSeeder::class);
    $this->seed(PepperCommercialSeeder::class);
});

it('calls action successfully if it has no errors', function () {
    $application = Application::firstWhere('guid', PepperConsumerSeeder::APPLICATION_SECURED_PEPPER);

    expect(fn () => app(CheckSubmissionErrors::class)($application))
        ->not->toThrow(ValidationException::class);
});

it('gets submission error when the application has no owner', function () {
    $application = Application::factory()->guest()
        ->withLoan()
        ->create();
    $application->loan->update([
        'selected_lender_quote_algorithm_slug' => 'nod-asset-angle',
    ]);

    expect(fn () => app(CheckSubmissionErrors::class)($application))
        ->toThrow(ValidationException::class)
        ->and(fn ($e) => expect($e->errors())->toMatchArray([
            'credentials' => 'The application has no owner.',
        ]));
});

it('gets submission error when the application has no active lender credentials', function () {
    $application = Application::factory()->owned()
        ->withLoan()
        ->create();
    $application->loan->update([
        'selected_lender_quote_algorithm_slug' => 'nod-asset-angle',
    ]);

    expect(fn () => app(CheckSubmissionErrors::class)($application))
        ->toThrow(ValidationException::class)
        ->and(fn ($e) => expect($e->errors())->toMatchArray([
            'credentials' => 'No active credentials for the selected lender.',
        ]));
});
