<?php

declare(strict_types=1);

use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->user = User::factory()
        ->active()
        ->create();

    $this->user->groups()->attach($this->brokerGroup);
    $this->user->defaultGroup()->associate($this->brokerGroup);
    $this->user->save();

    $this->application = Application::factory()
        ->for($this->brokerGroup, 'group')
        ->create(['owner_user_id' => $this->user->id]);

    Lead::withoutEvents(fn () => $this->application->leads()->create([
        'source' => Source::NotRecorded,
    ]));

    actingAs($this->user);
});

it('updates the introducer with a private introducer source', function () {
    $introducerGroup = Group::factory()->create();

    $introducerOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create(['introducer_group_id' => $introducerGroup->id]);

    $introducerUser = User::factory()->active()->create();
    $introducerUser->groups()->attach($introducerGroup);
    $introducerUser->defaultGroup()->associate($introducerGroup);
    $introducerUser->save();

    $introducerIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
    $introducerIndividual->introducerUsers()->attach($introducerUser);

    patchJson(route('api.v2.deals.introducer.update', $this->application->guid), [
        'source' => Source::ReferralPrivateIntroducer->value,
        'introducerGroupId' => $introducerGroup->id,
        'introducerUserId' => $introducerUser->id,
    ])
        ->assertNoContent();

    $this->application->refresh();

    expect($this->application)
        ->referred_by_id->toBe($introducerUser->id);

    $lead = $this->application->leads()->first();

    expect($lead)
        ->source->toBe(Source::ReferralPrivateIntroducer)
        ->introducer_business_name->toBe($introducerOrganisation->display_name)
        ->introducer_first_name->toBe($introducerIndividual->first_name);
});

it('updates the introducer with an asset finance exchange source', function () {
    $afxGroup = Group::factory()->create();

    $afxOrganisation = Organisation::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create(['introducer_group_id' => $afxGroup->id]);

    $afxUser = User::factory()->active()->create();
    $afxUser->groups()->attach($afxGroup);
    $afxUser->defaultGroup()->associate($afxGroup);
    $afxUser->save();

    $afxIndividual = Individual::factory()
        ->ownedByBrokerGroup($this->brokerGroup)
        ->create();
    $afxIndividual->introducerUsers()->attach($afxUser);

    patchJson(route('api.v2.deals.introducer.update', $this->application->guid), [
        'source' => Source::ReferralAssetFinanceExchange->value,
        'introducerGroupId' => $afxGroup->id,
        'introducerUserId' => $afxUser->id,
    ])
        ->assertNoContent();

    $this->application->refresh();

    expect($this->application)
        ->referred_by_id->toBe($afxUser->id);

    $lead = $this->application->leads()->first();

    expect($lead)
        ->source->toBe(Source::ReferralAssetFinanceExchange)
        ->introducer_business_name->toBe($afxOrganisation->display_name)
        ->introducer_first_name->toBe($afxIndividual->first_name);
});

it('clears introducer fields when changing to a non-private source', function () {
    $introducerUser = User::factory()->active()->create();

    $this->application->forceFill([
        'referred_by_id' => $introducerUser->id,
        'referred_by_support_id' => $introducerUser->id,
    ])->save();

    patchJson(route('api.v2.deals.introducer.update', $this->application->guid), [
        'source' => Source::ReferralWordOfMouth->value,
    ])
        ->assertNoContent();

    $this->application->refresh();

    expect($this->application)
        ->referred_by_id->toBeNull()
        ->referred_by_support_id->toBeNull();
});

it('denies updating introducer on a Closed Won deal', function () {
    $application = Application::factory()
        ->for($this->brokerGroup, 'group')
        ->won()
        ->create(['owner_user_id' => $this->user->id]);

    patchJson(route('api.v2.deals.introducer.update', $application->guid), [
        'source' => Source::WebformContact->value,
    ])
        ->assertForbidden();
});

it('denies updating introducer on an Asset Finance Exchange deal', function () {
    $afxUser = User::factory()->afx()->active()->create();

    $this->application->forceFill([
        'referred_by_id' => $afxUser->id,
    ])->save();

    patchJson(route('api.v2.deals.introducer.update', $this->application->guid), [
        'source' => Source::WebformContact->value,
    ])
        ->assertForbidden();
});

it('validates source is required', function () {
    patchJson(route('api.v2.deals.introducer.update', $this->application->guid), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['source']);
});

it('validates introducer fields are required when source is private introducer', function () {
    patchJson(route('api.v2.deals.introducer.update', $this->application->guid), [
        'source' => Source::ReferralPrivateIntroducer->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerGroupId', 'introducerUserId']);
});

it('validates introducer fields are required when source is asset finance exchange', function () {
    patchJson(route('api.v2.deals.introducer.update', $this->application->guid), [
        'source' => Source::ReferralAssetFinanceExchange->value,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['introducerGroupId', 'introducerUserId']);
});
