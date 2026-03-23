<?php

declare(strict_types=1);

use App\Actions\Applications\ExpandLead;
use App\Events\Lead\Expand;
use App\Exceptions\Applications\LeadExpandException;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('expands a consumer individual lead into a full application', function () {
    Event::fake([Expand::class]);

    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create();

    $application = app(ExpandLead::class)->__invoke($lead);

    expect($application)->toBeInstanceOf(Application::class);

    Event::assertDispatched(
        Expand::class,
        fn (Expand $event) => expect($event)->lead->is($lead)->toBeTrue(),
    );
});

it('maps lead person data onto the application', function () {
    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create([
        'person_1_first_name' => 'Leopold',
        'person_1_last_name' => 'McGarry',
        'person_1_email' => 'leo.mcgarry@westwing.test',
    ]);

    app(ExpandLead::class)->__invoke($lead);

    $person = $lead->application->fresh()->people()->first();

    expect($person)
        ->first_name->toBe('Leopold')
        ->last_name->toBe('McGarry')
        ->email->toBe('leo.mcgarry@westwing.test');
});

it('maps lead loan data onto the application', function () {
    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create([
        'loan_type' => 'Asset Finance',
    ]);

    app(ExpandLead::class)->__invoke($lead);

    $loan = $lead->application->fresh()->loan;

    expect($loan)->loan_type->toBe('Asset Finance');
});

it('skips expansion when the lead is already expanded', function () {
    Event::fake([Expand::class]);

    $lead = Lead::factory()->expanded()->consumerIndividual()->withoutAddress()->create();

    $application = app(ExpandLead::class)->__invoke($lead);

    expect($application)->toBeInstanceOf(Application::class);

    // Already-expanded leads are ignored — no Expand event is dispatched.
    Event::assertNotDispatched(Expand::class);

    // The expanded flag remains 1
    expect($lead->fresh()->expanded)->toBe(1);
});

it('throws a LeadExpandException when required lead fields are missing', function () {
    $lead = Lead::factory()->create([
        'application_type' => 'Consumer - Individual',
        'loan_type' => 'Asset Finance',
        'person_1_first_name' => null,
        'person_1_last_name' => null,
    ]);

    app(ExpandLead::class)->__invoke($lead);
})->throws(LeadExpandException::class);

it('throws a LeadExpandException when no application is associated with the lead', function () {
    $lead = Lead::factory()->withoutApplication()->create([
        'application_type' => 'Consumer - Individual',
        'loan_type' => 'Asset Finance',
        'person_1_first_name' => 'Leo',
        'person_1_last_name' => 'McGarry',
    ]);

    app(ExpandLead::class)->__invoke($lead);
})->throws(LeadExpandException::class);

it('creates address and occupancy records when address fields are present', function () {
    $lead = Lead::factory()->consumerIndividual()->create([
        'person_1_address_1_street_number' => '262',
        'person_1_address_1_street_name' => 'Marion',
        'person_1_address_1_street_type' => 'Road',
        'person_1_address_1_suburb' => 'Netley',
        'person_1_address_1_state' => 'South Australia',
        'person_1_address_1_postcode' => '5037',
        'person_1_address_1_country' => 'Australia',
    ]);

    $application = app(ExpandLead::class)->__invoke($lead);

    expect($application)
        ->addresses()->count()->toBeGreaterThan(0)
        ->occupancies()->count()->toBeGreaterThan(0);
});

it('does not create address records when address fields are missing', function () {
    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create();

    $addressCountBefore = $lead->application->addresses()->count();

    $application = app(ExpandLead::class)->__invoke($lead);

    expect($application)->addresses()->count()->toBe($addressCountBefore);
});

it('dispatches the Expand event after a successful expansion', function () {
    Event::fake([Expand::class]);

    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create();

    app(ExpandLead::class)->__invoke($lead);

    Event::assertDispatched(
        Expand::class,
        fn (Expand $event) => expect($event)->lead->is($lead)->toBeTrue(),
    );
});

it('marks a scenario lead application as draft active', function () {
    $lead = Lead::factory()->scenario()->consumerIndividual()->withoutAddress()->create();

    $application = app(ExpandLead::class)->__invoke($lead);

    expect($application)
        ->status->toEqual('Draft')
        ->stage->toEqual('Active');
});

it('returns the expanded application', function () {
    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create();

    $application = app(ExpandLead::class)->__invoke($lead);

    expect($application)
        ->toBeInstanceOf(Application::class)
        ->id->toBe($lead->application_id);
});
