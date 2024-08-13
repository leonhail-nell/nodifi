<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksSnowflakes::class,
)->group('Services');

it('can run the other submit service', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->withLoan()->create();

    $this
        ->postJson(route('run-service', 'other-submit'), [
            'data' => [
                'application' => $application->guid,
                'name' => 'Test Lender',
                'reference' => 'A-01234567',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertOk();
});

it('should have updated loan details', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->withLoan()->create();

    $this
        ->postJson(route('run-service', 'other-submit'), [
            'data' => [
                'application' => $application->guid,
                'name' => 'Test Lender',
                'reference' => 'A-01234567',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    tap($application->refresh()->loan, function (Loan $loan) {
        expect($loan->other_lender_name)->toBe('Test Lender');
        expect($loan->actual_lender_reference)->toBe('A-01234567');
    });
});

it('should have updated application details', function () {
    $this->travelTo('2022-09-15');

    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->withLoan()->create();

    $this
        ->postJson(route('run-service', 'other-submit'), [
            'data' => [
                'application' => $application->guid,
                'name' => 'Test Lender',
                'reference' => 'A-01234567',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')));

    tap($application->refresh(), function (Application $application) {
        EnumAssertions::assertSameEnum(ApplicationTarget::other(), $application->target);
        EnumAssertions::assertSameEnum(ApplicationStatus::submitted(), $application->status);
        EnumAssertions::assertSameEnum(ApplicationStage::submittedToLender(), $application->stage);

        expect($application->submitted_to_lender_date->is('2022-09-15'))->toBeTrue();
    });
});

it('should not allow overwrite of assister application target', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->withLoan()->create([
        'target' => ApplicationTarget::assister(),
    ]);

    $this
        ->postJson(route('run-service', 'other-submit'), [
            'data' => [
                'application' => $application->guid,
                'name' => 'Test Lender',
                'reference' => 'A-01234567',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors('application');
});

it('should allow overwrite of lender application target', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->withLoan()->create([
        'target' => ApplicationTarget::lender(),
    ]);

    $this
        ->postJson(route('run-service', 'other-submit'), [
            'data' => [
                'application' => $application->guid,
                'name' => 'Test Lender',
                'reference' => 'A-01234567',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(Response::HTTP_OK);

    EnumAssertions::assertSameEnum(ApplicationTarget::other(), $application->refresh()->target);
});

it('should validate required fields', function (string $field) {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->withLoan()->create();

    $this
        ->postJson(route('run-service', 'other-submit'), [
            'data' => Arr::except([
                'application' => $application->guid,
                'name' => 'Test Lender',
                'reference' => 'A-01234567',
            ], $field),
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
        ->assertJsonValidationErrors($field);
})->with('requiredFieldsProvider');

it('should validate the application ownership of the user', function () {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->owned()->withLoan()->create();

    $this
        ->postJson(route('run-service', 'other-submit'), [
            'data' => [
                'application' => $application->guid,
                'name' => 'Test Lender',
                'reference' => 'A-01234567',
            ],
        ], $this->authenticateAs($this->resolveActor('user')))
        ->assertForbidden();
});

dataset('requiredFieldsProvider', function () {
    yield 'Application GUID' => ['application'];

    yield 'Name' => ['name'];
});
