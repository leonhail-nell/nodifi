<?php

declare(strict_types=1);

namespace Tests\Feature\Crm\Organisations\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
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

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();

    $this->introducerGroup = Group::factory()->create();
    $this->organisation->update(['introducer_group_id' => $this->introducerGroup->id]);

    $this->introducerUser = User::factory()->create(['default_group_id' => $this->introducerGroup->id]);

    // Clear existing applications
    Application::query()->delete();

    Date::setTestNow('2025-01-01');

    // Application 1: Referred by introducer user in the group
    $this->app1 = Application::factory()
        ->owned($this->broker)
        ->create([
            'group_id' => $this->brokerGroup->id,
            'description' => 'Education Loan for University',
            'enquiry_reference' => 'ENQ-12345',
            'referred_by_id' => $this->introducerUser->id,
        ]);
    $this->app1->update(['status' => ApplicationStatus::submitted()]);

    // Application 2: Closed won - should NOT be included
    $this->app2 = Application::factory()
        ->owned($this->broker)
        ->create([
            'group_id' => $this->brokerGroup->id,
            'status' => ApplicationStatus::closedWon(),
            'referred_by_id' => $this->introducerUser->id,
        ]);
    $this->app2->update(['status' => ApplicationStatus::closedWon()]);

    Date::setTestNow('2025-02-01');

    // Application 3: Referred by introducer user
    $this->app3 = Application::factory()
        ->owned($this->broker)
        ->create([
            'group_id' => $this->brokerGroup->id,
            'description' => 'Motorbike Loan',
            'enquiry_reference' => 'ENL-67890',
            'referred_by_id' => $this->introducerUser->id,
        ]);
    $this->app3->update(['status' => ApplicationStatus::submitted()]);

    // Application 4: NOT referred by anyone in that group
    $this->app4 = Application::factory()
        ->owned($this->broker)
        ->create([
            'group_id' => $this->brokerGroup->id,
            'description' => 'Other Loan',
            'referred_by_id' => User::factory()->create(['default_group_id' => Group::factory()->create()->id])->id,
        ]);
});

it('returns paginated applications for the introducer in organisation context', function () {
    getJson(route('api.v2.organisations.introducers.applications', [
        'organisation' => $this->organisation->id,
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.1.id', $this->app1->id)
            ->where('data.0.id', $this->app3->id)
            ->etc()
        );
});

it('can filter applications by description or enquiry reference for introducer', function () {
    getJson(route('api.v2.organisations.introducers.applications', [
        'organisation' => $this->organisation->id,
        'filter' => 'University',
    ]))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $this->app1->id);
});

it('can sort introducer applications', function () {
    getJson(route('api.v2.organisations.introducers.applications', [
        'organisation' => $this->organisation->id,
        'sort' => 'description',
        'order' => 1,
    ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $this->app1->id)
        ->assertJsonPath('data.1.id', $this->app3->id);
});

it('does not return applications owned by other broker groups', function () {
    $otherBrokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->app5 = Application::factory()
        ->create([
            'group_id' => $otherBrokerGroup->id,
            'description' => 'Other Group Loan',
            'referred_by_id' => $this->introducerUser->id,
        ]);
    $this->app5->update(['status' => ApplicationStatus::submitted()]);

    getJson(route('api.v2.organisations.introducers.applications', [
        'organisation' => $this->organisation->id,
    ]))
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data', 2)
            ->where('data.0.id', $this->app3->id)
            ->where('data.1.id', $this->app1->id)
            ->etc()
        );
});
