<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\User;
use App\Values\AustralianPhoneNumber;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('SMS');

beforeEach(function () {
    $brokerGroup = Group::factory()->newcrm()->create();

    $this->broker = $this->resolveActor('user');
    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    $this->individual = Individual::factory()->create([
        'phone' => AustralianPhoneNumber::make('0400000000'),
        'is_sole_trader' => false,
        'owning_broker_group_id' => $brokerGroup->id,
    ]);

    $this->introducerGroup = Group::factory()->introducer()->create(['active' => true]);

    $this->organisation = Organisation::factory()
        ->ownedByBrokerGroup($brokerGroup)
        ->create([
            'introducer_group_id' => $this->introducerGroup->id,
        ]);

    $this->introducerUser = User::factory()->active()->create([
        'default_group_id' => $this->introducerGroup->id,
    ]);

    $this->individual->introducerUsers()->attach($this->introducerUser);
    $this->introducerUser->groups()->attach($this->introducerGroup);

    $this->introducerUser->userSetting()->update([
        'introducer' => true,
        'introducer_support' => false,
        'introducer_phone' => '0412345678',
    ]);

    actingAs($this->broker);
});

it('includes the individual as a recipient when they have a phone number', function () {
    getJson(route('api.v2.individuals.sms.available-recipients', $this->individual))
        ->assertOk()
        ->tap(function ($response) {
            $recipients = $response->json();

            expect($recipients)
                ->toHaveCount(2)
                ->and($recipients[0])
                ->id->toBe($this->individual->id)
                ->name->toBe($this->individual->phone->formatted())
                ->mobilePhone->toBe('0400000000');
        });
});

it('includes introducer users with an introducer_phone as recipients', function () {
    getJson(route('api.v2.individuals.sms.available-recipients', $this->individual))
        ->assertOk()
        ->tap(function ($response) {
            $recipients = $response->json();

            expect($recipients)
                ->toHaveCount(2)
                ->and($recipients[1])
                ->id->toBe($this->introducerUser->id)
                ->name->toBe("0412 345 678 ({$this->organisation->display_name})")
                ->mobilePhone->toBe('0412345678');
        });
});

it('excludes the individual when they have no phone number', function () {
    $this->individual->update(['phone' => null]);

    getJson(route('api.v2.individuals.sms.available-recipients', $this->individual))
        ->assertOk()
        ->tap(function ($response) {
            $recipients = $response->json();

            expect($recipients)
                ->toHaveCount(1)
                ->and($recipients[0])
                ->id->toBe($this->introducerUser->id);
        });
});

it('excludes introducer users without an introducer_phone', function () {
    $this->introducerUser->userSetting()->update(['introducer_phone' => null]);

    getJson(route('api.v2.individuals.sms.available-recipients', $this->individual))
        ->assertOk()
        ->tap(function ($response) {
            $recipients = $response->json();

            expect($recipients)
                ->toHaveCount(1)
                ->and($recipients[0])
                ->id->toBe($this->individual->id);
        });
});

it('returns only the individual when they are a sole trader', function () {
    $this->individual->update(['is_sole_trader' => true]);

    getJson(route('api.v2.individuals.sms.available-recipients', $this->individual))
        ->assertOk()
        ->tap(function ($response) {
            $recipients = $response->json();

            // Sole traders: introducer block is skipped entirely.
            expect($recipients)
                ->toHaveCount(1)
                ->and($recipients[0])
                ->id->toBe($this->individual->id);
        });
});

it('returns an empty list when sole trader has no phone and there are no introducers to check', function () {
    $this->individual->update([
        'is_sole_trader' => true,
        'phone' => null,
    ]);

    getJson(route('api.v2.individuals.sms.available-recipients', $this->individual))
        ->assertOk()
        ->tap(function ($response) {
            expect($response->json())->toHaveCount(0);
        });
});

it('can have multiple introducer recipients', function () {
    $secondIntroducerUser = User::factory()->active()->create([
        'default_group_id' => $this->introducerGroup->id,
    ]);

    $this->individual->introducerUsers()->attach($secondIntroducerUser);
    $secondIntroducerUser->groups()->attach($this->introducerGroup);

    $secondIntroducerUser->userSetting()->update([
        'introducer' => true,
        'introducer_support' => false,
        'introducer_phone' => '0499999999',
    ]);

    getJson(route('api.v2.individuals.sms.available-recipients', $this->individual))
        ->assertOk()
        ->tap(function ($response) {
            $recipients = $response->json();

            // Individual + 2 introducers.
            expect($recipients)->toHaveCount(3);
        });
});

it('excludes introducer users that have the same phone number as the individual', function () {
    $this->introducerUser->userSetting()->update([
        'introducer_phone' => $this->individual->phone->value(),
    ]);

    getJson(route('api.v2.individuals.sms.available-recipients', $this->individual))
        ->assertOk()
        ->tap(function ($response) {
            $recipients = $response->json();

            // Only the individual should be returned, the introducer is filtered out.
            expect($recipients)
                ->toHaveCount(1)
                ->and($recipients[0])
                ->id->toBe($this->individual->id);
        });
});
