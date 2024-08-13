<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Lead;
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

it('returns the paginated list of leads', function (): void {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->times(2)->create();

    $this
        ->withResourceType('leads')
        ->doSearch()
        ->assertOk()
        ->assertFetchedMany($lead)
        ->assertJsonSchema('schemas/lead.index.json');
});

it('sets valid application type enum values', function (?string $applicationType): void {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create([
        'application_type' => $applicationType,
    ]);

    $this
        ->withResourceType('leads')
        ->doRead($lead->getKey())
        ->assertOk()
        ->assertFetchedOne($lead)
        ->assertJsonSchema('schemas/lead.show.json');
})->with('applicationTypeDataProvider');

it('sets valid loan type enum values for leads', function (?string $loanType): void {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create([
        'loan_type' => $loanType,
    ]);

    $this
        ->withResourceType('leads')
        ->doRead($lead->getKey())
        ->assertOk()
        ->assertFetchedOne($lead)
        ->assertJsonSchema('schemas/lead.show.json');
})->with('loanTypeDataProvider');

it('sets valid form enum values', function (?string $form): void {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create([
        'form' => $form,
    ]);

    $this
        ->withResourceType('leads')
        ->doRead($lead->getKey())
        ->assertOk()
        ->assertFetchedOne($lead)
        ->assertJsonSchema('schemas/lead.show.json');
})->with('formDataProvider');

it('sets valid for business 1 gst registered enum values', function (?string $boolean): void {
    /** @var \App\Models\Application\Lead $lead */
    $lead = Lead::factory()->create([
        'business_1_gst_registered' => $boolean,
    ]);

    $this
        ->withResourceType('leads')
        ->doRead($lead->getKey())
        ->assertOk()
        ->assertFetchedOne($lead)
        ->assertJsonSchema('schemas/lead.show.json');
})->with('booleanProvider');

dataset('applicationTypeDataProvider', function () {
    yield 'Consumer - Individual' => ['Consumer - Individual'];

    yield 'Consumer - Individual - Non Borrowing Spouse' => ['Consumer - Individual - Non Borrowing Spouse'];

    yield 'Consumer - Joint' => ['Consumer - Joint'];

    yield 'Commercial - Company' => ['Commercial - Company'];

    yield 'Commercial - Partnership' => ['Commercial - Partnership'];

    yield 'Commercial - PAYG Chattel Mortgage' => ['Commercial - PAYG Chattel Mortgage'];

    yield 'Commercial - Sole Trader' => ['Commercial - Sole Trader'];

    yield 'Commercial - Trust - Individual Trustee' => ['Commercial - Trust - Individual Trustee'];

    yield 'Commercial - Trust - Company Trustee' => ['Commercial - Trust - Company Trustee'];

    yield 'Null' => [null];
});

dataset('loanTypeDataProvider', function () {
    yield 'Asset Finance' => ['Asset Finance'];

    yield 'Property Finance' => ['Property Finance'];

    yield 'Unsecured' => ['Unsecured'];

    yield 'Novated Lease' => ['Novated Lease'];

    yield 'Null' => [null];
});

dataset('formDataProvider', function () {
    yield 'Start Quote' => ['Start Quote'];

    yield 'Tick n Flick' => ['Tick n Flick'];

    yield 'AFX Tick Flick' => ['AFX Tick Flick'];

    yield 'MyCRM Tick Flick' => ['MyCRM Tick Flick'];

    yield 'Scenario' => ['Scenario'];

    yield 'Price My Car' => ['Price My Car'];

    yield 'Dealercell' => ['Dealercell'];

    yield 'Car Buyers' => ['Car Buyers'];

    yield 'Leadify' => ['Leadify'];

    yield 'Null' => [null];
});

dataset('booleanProvider', function () {
    yield 'Yes' => ['Yes'];

    yield 'No' => ['No'];

    yield 'Null' => [null];
});
