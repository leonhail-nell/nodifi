<?php

declare(strict_types=1);

use App\Events\Lead\Expand;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Nodifi\Services\LeadExpandService;
use Illuminate\Support\Facades\Event;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Services');

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));
});

it('expands a consumer individual lead into a full application', function () {
    Event::fake([Expand::class]);

    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create();

    (new LeadExpandService($lead->application, false))->expandTo($lead);

    $lead->refresh();

    expect($lead->expanded)->toBe(1);

    Event::assertDispatched(Expand::class, fn (Expand $e) => $e->lead->is($lead));
});

it('maps lead person data onto the application', function () {
    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create([
        'person_1_first_name' => 'Leopold',
        'person_1_last_name' => 'McGarry',
        'person_1_email' => 'leo.mcgarry@westwing.test',
    ]);

    (new LeadExpandService($lead->application, false))->expandTo($lead);

    $person = $lead->application->fresh()->people()->first();

    expect($person->first_name)->toBe('Leopold');
    expect($person->last_name)->toBe('McGarry');
    expect($person->email)->toBe('leo.mcgarry@westwing.test');
});

it('maps lead loan data onto the application', function () {
    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create([
        'loan_type' => 'Asset Finance',
    ]);

    (new LeadExpandService($lead->application, false))->expandTo($lead);

    $loan = $lead->application->fresh()->loan;

    expect($loan->loan_type)->toBe('Asset Finance');
});

it('skips expansion when the lead is already expanded', function () {
    Event::fake([Expand::class]);

    $lead = Lead::factory()->expanded()->consumerIndividual()->withoutAddress()->create();

    (new LeadExpandService($lead->application, false))->expandTo($lead);

    // Already-expanded leads are ignored — no Expand event is dispatched.
    Event::assertNotDispatched(Expand::class);
    // The expanded flag remains 1
    expect($lead->fresh()->expanded)->toBe(1);
});

it('aborts with 400 when required lead fields are missing', function () {
    $lead = Lead::factory()->create([
        'application_type' => 'Consumer - Individual',
        'loan_type' => 'Asset Finance',
        'person_1_first_name' => null,
        'person_1_last_name' => null,
    ]);

    (new LeadExpandService($lead->application, false))->expandTo($lead);
})->throws(\Symfony\Component\HttpKernel\Exception\HttpException::class);

it('aborts with 400 when no application is associated with the lead', function () {
    $lead = Lead::factory()->withoutApplication()->create([
        'application_type' => 'Consumer - Individual',
        'loan_type' => 'Asset Finance',
        'person_1_first_name' => 'Leo',
        'person_1_last_name' => 'McGarry',
    ]);

    (new LeadExpandService(Application::make(), false))->expandTo($lead);
})->throws(\Symfony\Component\HttpKernel\Exception\HttpException::class);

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

    (new LeadExpandService($lead->application, false))->expandTo($lead);

    $application = $lead->application->fresh();

    expect($application->addresses()->count())->toBeGreaterThan(0);
    expect($application->occupancies()->count())->toBeGreaterThan(0);
});

it('does not create address records when address fields are missing', function () {
    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create();

    $application = $lead->application;
    $addressCountBefore = $application->addresses()->count();

    (new LeadExpandService($application, false))->expandTo($lead);

    expect($application->fresh()->addresses()->count())->toBe($addressCountBefore);
});

it('dispatches the Expand event after a successful expansion', function () {
    Event::fake([Expand::class]);

    $lead = Lead::factory()->consumerIndividual()->withoutAddress()->create();

    (new LeadExpandService($lead->application, false))->expandTo($lead);

    Event::assertDispatched(Expand::class, fn (Expand $e) => $e->lead->is($lead));
});

it('marks a scenario lead application as draft active', function () {
    $lead = Lead::factory()->scenario()->consumerIndividual()->withoutAddress()->create();

    (new LeadExpandService($lead->application, false))->expandTo($lead);

    $application = $lead->application->fresh();

    expect((string) $application->status)->toBe('Draft');
    expect((string) $application->stage)->toBe('Active');
});
