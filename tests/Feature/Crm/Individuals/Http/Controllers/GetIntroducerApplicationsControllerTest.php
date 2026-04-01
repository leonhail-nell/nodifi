<?php

declare(strict_types=1);

namespace Tests\Feature\Crm\Individuals\Http\Controllers;

use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\User;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);
    $this->broker->save();

    actingAs($this->broker);

    $this->individual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $this->introducerUser = User::factory()->create();

    // Ensure the introducer user is linked to the individual for scope bindings
    $this->individual->introducerUsers()->attach($this->introducerUser);

    // Clear existing applications to prevent leakage
    Application::query()->delete();

    Date::setTestNow('2025-01-01');

    // Application 1: Referred by introducer
    $this->app1 = Application::factory()
        ->owned($this->broker)->withLoan()
        ->create([
            'group_id' => $this->brokerGroup->id,
            'description' => 'Education Loan for University',
            'enquiry_reference' => 'ENQ-12345',
            'referred_by_id' => $this->introducerUser->id,
        ]);
    $this->app1->loan->update([
        'actual_lender_id' => Lender::where('slug', LenderSlug::Westpac->value)->value('id'),
    ]);
    $this->app1->update(['status' => ApplicationStatus::submitted()]);

    // Application 2: Referred by SOMEONE ELSE - should NOT be included
    $this->app2 = Application::factory()
        ->owned($this->broker)
        ->withLoan()

        ->create([
            'group_id' => $this->brokerGroup->id,
            'referred_by_id' => User::factory()->create()->id,
        ]);

    // Application 3: Closed won - should NOT be included
    $this->app3 = Application::factory()
        ->owned($this->broker)
        ->create([
            'group_id' => $this->brokerGroup->id,
            'status' => ApplicationStatus::closedWon(),
            'referred_by_id' => $this->introducerUser->id,
        ]);
    $this->app3->update(['status' => ApplicationStatus::closedWon()]);

    Date::setTestNow('2025-02-01');

    // Application 4: Referred by introducer
    $this->app4 = Application::factory()
        ->owned($this->broker)->withLoan()
        ->withPurchases([
            'year_of_manufacture' => 2024,
            'make' => 'Motorbike',
            'model' => 'Loan',
            'variant' => 'X',
            'purchase_price' => 10000,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
        ])
        ->create([
            'group_id' => $this->brokerGroup->id,
            'enquiry_reference' => 'ENL-67890',
            'referred_by_id' => $this->introducerUser->id,
        ]);
    $this->app4->loan->update([
        'actual_lender_id' => Lender::where('slug', LenderSlug::Capital->value)->value('id'),
    ]);

    $this->app4->update(['status' => ApplicationStatus::submitted()]);
});

it('returns paginated applications for the introducer', function () {
    getJson(route('api.v2.individuals.introducers.applications', [
        'individual' => $this->individual->id,
        'introducerUser' => $this->introducerUser->id,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.1.id', $this->app1->id)
            ->where('data.0.id', $this->app4->id)
            ->etc()
        );
});

it('handles pagination', function () {
    getJson(route('api.v2.individuals.introducers.applications', [
        'individual' => $this->individual->id,
        'introducerUser' => $this->introducerUser->id,
        'per_page' => 1,
        'page' => 1,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 1)
            ->where('meta.current_page', 1)
            ->where('meta.per_page', 1)
            ->etc()
        );
});

it('can filter applications by description or enquiry reference or lender', function () {
    // Description part
    getJson(route('api.v2.individuals.introducers.applications', [
        'individual' => $this->individual->id,
        'introducerUser' => $this->introducerUser->id,
        'filter' => 'University',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app1->id);

    // Enquiry reference
    getJson(route('api.v2.individuals.introducers.applications', [
        'individual' => $this->individual->id,
        'introducerUser' => $this->introducerUser->id,
        'filter' => 'ENL-67890',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app4->id);

    // Lender
    getJson(route('api.v2.individuals.introducers.applications', [
        'individual' => $this->individual->id,
        'introducerUser' => $this->introducerUser->id,
        'filter' => 'cap',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app4->id);
});

it('can sort applications', function () {
    // Sort by description ASC
    getJson(route('api.v2.individuals.introducers.applications', [
        'individual' => $this->individual->id,
        'introducerUser' => $this->introducerUser->id,
        'sort' => 'description',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app4->id)
        ->assertJsonPath('data.1.id', $this->app1->id);

    // Sort by description DESC
    getJson(route('api.v2.individuals.introducers.applications', [
        'individual' => $this->individual->id,
        'introducerUser' => $this->introducerUser->id,
        'sort' => 'description',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app1->id)
        ->assertJsonPath('data.1.id', $this->app4->id);

    // Sort by updated_at ASC
    getJson(route('api.v2.individuals.introducers.applications', [
        'individual' => $this->individual->id,
        'introducerUser' => $this->introducerUser->id,
        'sort' => 'updated_at',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app1->id)
        ->assertJsonPath('data.1.id', $this->app4->id);

    // Sort by updated_at DESC
    getJson(route('api.v2.individuals.introducers.applications', [
        'individual' => $this->individual->id,
        'introducerUser' => $this->introducerUser->id,
        'sort' => 'updated_at',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app4->id)
        ->assertJsonPath('data.1.id', $this->app1->id);

    // Sort by lender ASC
    getJson(route('api.v2.individuals.introducers.applications', [
        'individual' => $this->individual->id,
        'introducerUser' => $this->introducerUser->id,
        'sort' => 'lender',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.id', $this->app4->id)
        ->assertJsonPath('data.1.id', $this->app1->id);
});
