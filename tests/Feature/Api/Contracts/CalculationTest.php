<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Application;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
)->group('Contract');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('can list calculation resource', function (): void {
    /** @var \Illumiante\Support\Collection<array-key, App\Models\Application\Application> */
    Application::factory()->times(20)
        ->consumerIndividual()
        ->create();

    $this
        ->withResourceType('calculations')
        ->doSearch()
        ->assertOk()
        ->assertJsonSchema('schemas/calculation.index.json');
});

it('can show calculation resource', function (): void {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $this
        ->withResourceType('calculations')
        ->doRead($application->calculation->getKey())
        ->assertOk()
        ->assertFetchedOne($application->calculation)
        ->assertJsonSchema('schemas/calculation.show.json');
});

it('sets valid application type enum values', function (?string $applicationType): void {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->calculation()->update(['application_type' => $applicationType]);

    $this
        ->withResourceType('calculations')
        ->doRead($application->calculation->getKey())
        ->assertOk()
        ->assertFetchedOne($application->calculation)
        ->assertJsonSchema('schemas/calculation.show.json');
})->with('applicationTypeProvider');

it('sets valid app loan type enum values', function (?string $appLoanType): void {
    /** @var \App\Models\Application\Application */
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->calculation()->update(['app_loan_type' => $appLoanType]);

    $this
        ->withResourceType('calculations')
        ->doRead($application->calculation->getKey())
        ->assertOk()
        ->assertFetchedOne($application->calculation)
        ->assertJsonSchema('schemas/calculation.show.json');
})->with('appLoanTypeProvider');

dataset('applicationTypeProvider', function () {
    yield 'Consumer - Individual' => ['Consumer - Individual'];

    yield 'Consumer - Individual - Non Borrowing Spouse' => ['Consumer - Individual - Non Borrowing Spouse'];

    yield 'Consumer - Joint' => ['Consumer - Joint'];

    yield 'Commercial - Company' => ['Commercial - Company'];

    yield 'Commercial - Partnership' => ['Commercial - Partnership'];

    yield 'Commercial - PAYG Chattel Mortgage' => ['Commercial - PAYG Chattel Mortgage'];

    yield 'Commercial - Sole Trader' => ['Commercial - Sole Trader'];

    yield 'Commercial - Trust - Individual Trustee' => ['Commercial - Trust - Individual Trustee'];

    yield 'Commercial - Trust - Company Trustee' => ['Commercial - Trust - Company Trustee'];

    yield 'null' => [null];
});

dataset('appLoanTypeProvider', function () {
    yield 'Commercial Asset' => ['Commercial Asset'];

    yield 'Consumer Asset' => ['Consumer Asset'];

    yield 'Business Funding' => ['Business Funding'];

    yield 'Personal Loan' => ['Personal Loan'];

    yield 'null' => [null];
});
