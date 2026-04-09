<?php

declare(strict_types=1);

namespace Tests\Feature\Crm\Organisations\Http\Controllers;

use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Values\ApplicationStatus;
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

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    // Clear existing applications to prevent leakage
    Application::query()->delete();

    Date::setTestNow('2025-01-01');

    // Application 1: Active, as applicant
    $this->app1 = Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromOrganisation($this->organisation)
        ->create([
            'group_id' => $this->brokerGroup->id,
            'description' => 'Education Loan for University',
            'enquiry_reference' => 'ENQ-12345',
        ]);
    $this->app1->loan->update([
        'actual_lender_id' => Lender::where('slug', LenderSlug::Westpac->value)->value('id'),
    ]);
    $this->app1->update(['status' => ApplicationStatus::submitted()]);

    // Application 2: Closed won - should NOT be included
    $this->app2 = Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromOrganisation($this->organisation)
        ->create([
            'group_id' => $this->brokerGroup->id,
            'status' => ApplicationStatus::closedWon(),
        ]);
    $this->app2->loan->update([
        'actual_lender_id' => Lender::where('slug', LenderSlug::AFS->value)->value('id'),
    ]);
    $this->app2->update(['status' => ApplicationStatus::closedWon()]);

    Date::setTestNow('2025-02-01');

    // Application 3: Active, as applicant
    $this->app3 = Application::factory()
        ->owned($this->broker)
        ->withApplicantCreatedFromOrganisation($this->organisation)
        ->create([
            'group_id' => $this->brokerGroup->id,
            'description' => 'Motorbike Loan',
            'enquiry_reference' => 'ENL-67890',
        ]);
    $this->app3->loan->update([
        'actual_lender_id' => Lender::where('slug', LenderSlug::Capital->value)->value('id'),
    ]);
    $this->app3->update(['status' => ApplicationStatus::submitted()]);
});

it('returns paginated applications for the organisation', function () {
    getJson(route('api.v2.organisations.applications', ['organisation' => $this->organisation->id]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.1.id', $this->app1->id)
            ->has('data.1', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('guid')
                ->where('enquiryReference', 'ENQ-12345')
                ->where('description', 'Education Loan for University')
                ->etc()
            )
            ->where('data.0.id', $this->app3->id)
            ->has('data.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->has('guid')
                ->where('enquiryReference', 'ENL-67890')
                ->where('description', 'Motorbike Loan')
                ->etc()
            )
            ->etc()
        );
});

it('handles pagination', function () {
    getJson(route('api.v2.organisations.applications', [
        'organisation' => $this->organisation->id,
        'per_page' => 2,
        'page' => 1,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('meta.current_page', 1)
            ->where('meta.per_page', 2)
            ->etc()
        );
});

it('can filter applications by description or enquiry reference or lender', function () {
    // Description part
    getJson(route('api.v2.organisations.applications', [
        'organisation' => $this->organisation->id,
        'filter' => 'University',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app1->id);

    // Enquiry reference
    getJson(route('api.v2.organisations.applications', [
        'organisation' => $this->organisation->id,
        'filter' => 'ENQ-12345',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app1->id);

    // Lender
    getJson(route('api.v2.organisations.applications', [
        'organisation' => $this->organisation->id,
        'filter' => 'cap',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app3->id);
});

it('can sort applications', function () {
    // Sort by description ASC
    getJson(route('api.v2.organisations.applications', [
        'organisation' => $this->organisation->id,
        'sort' => 'description',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app1->id)
        ->assertJsonPath('data.1.id', $this->app3->id);

    // Sort by description DESC
    getJson(route('api.v2.organisations.applications', [
        'organisation' => $this->organisation->id,
        'sort' => 'description',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app3->id)
        ->assertJsonPath('data.1.id', $this->app1->id);

    // Sort by updated_at ASC
    getJson(route('api.v2.organisations.applications', [
        'organisation' => $this->organisation->id,
        'sort' => 'updated_at',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app1->id)
        ->assertJsonPath('data.1.id', $this->app3->id);

    // Sort by updated_at DESC
    getJson(route('api.v2.organisations.applications', [
        'organisation' => $this->organisation->id,
        'sort' => 'updated_at',
        'order' => 0,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app3->id)
        ->assertJsonPath('data.1.id', $this->app1->id);

    // Sort by lender ASC
    getJson(route('api.v2.organisations.applications', [
        'organisation' => $this->organisation->id,
        'sort' => 'lender',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.id', $this->app3->id)
        ->assertJsonPath('data.1.id', $this->app1->id);
});
