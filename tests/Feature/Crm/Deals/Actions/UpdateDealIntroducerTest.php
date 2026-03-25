<?php

declare(strict_types=1);

use App\Crm\Deals\Actions\UpdateDealIntroducer;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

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

    $this->action = app(UpdateDealIntroducer::class);

    actingAs($this->user);
});

it('sets referral fields and populates lead for private introducer', function () {
    $introducerGroup = Group::factory()->create();

    Organisation::factory()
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

    $this->action->__invoke(
        application: $this->application,
        source: Source::ReferralPrivateIntroducer,
        introducerGroup: $introducerGroup,
        introducerUser: $introducerUser,
    );

    $this->application->refresh();

    expect($this->application)
        ->referred_by_id->toBe($introducerUser->id);

    $lead = $this->application->leads()->first();

    expect($lead)
        ->source->toBe(Source::ReferralPrivateIntroducer)
        ->introducer_first_name->toBe($introducerIndividual->first_name)
        ->introducer_last_name->toBe($introducerIndividual->last_name);
});

it('clears referral and lead fields for non-private source', function () {
    $existingUser = User::factory()->active()->create();

    $this->application->forceFill([
        'referred_by_id' => $existingUser->id,
        'referred_by_support_id' => $existingUser->id,
    ])->save();

    Lead::withoutEvents(fn () => $this->application->leads()->first()->update([
        'introducer_first_name' => 'John',
        'introducer_business_name' => 'Acme Pty Ltd',
    ]));

    $this->action->__invoke(
        application: $this->application,
        source: Source::WebformContact,
    );

    $this->application->refresh();

    expect($this->application)
        ->referred_by_id->toBeNull()
        ->referred_by_support_id->toBeNull();

    $lead = $this->application->leads()->first();

    expect($lead)
        ->source->toBe(Source::WebformContact)
        ->introducer_first_name->toBeNull()
        ->introducer_business_name->toBeNull();
});

it('does not create duplicate leads when invoked multiple times', function () {
    $introducerGroup = Group::factory()->create();
    $introducerUser = User::factory()->active()->create();
    $introducerUser->groups()->attach($introducerGroup);
    $introducerUser->defaultGroup()->associate($introducerGroup);
    $introducerUser->save();

    $afxIntroducer = User::factory()->withDefaultGroup()
        ->groupAppManager()
        ->active()
        ->referralAgreementExecutor()
        ->create();

    $this->action->__invoke(
        application: $this->application,
        source: Source::ReferralPrivateIntroducer,
        introducerGroup: $introducerGroup,
        introducerUser: $introducerUser,
    );

    $this->action->__invoke(
        application: $this->application,
        source: Source::ReferralAssetFinanceExchange,
        introducerGroup: $afxIntroducer->defaultGroup,
        introducerUser: $afxIntroducer,
    );

    expect($this->application->leads()->count())->toBe(1);
});

it('falls back to group data when no organisation or individual exists', function () {
    $introducerGroup = Group::factory()->create();

    $introducerUser = User::factory()->active()->create();
    $introducerUser->groups()->attach($introducerGroup);
    $introducerUser->defaultGroup()->associate($introducerGroup);
    $introducerUser->save();

    $this->action->__invoke(
        application: $this->application,
        source: Source::ReferralPrivateIntroducer,
        introducerGroup: $introducerGroup,
        introducerUser: $introducerUser,
    );

    $lead = $this->application->leads()->first();

    expect($lead)
        ->introducer_business_name->toBe($introducerGroup->name)
        ->introducer_first_name->toBe($introducerUser->first_name);
});
