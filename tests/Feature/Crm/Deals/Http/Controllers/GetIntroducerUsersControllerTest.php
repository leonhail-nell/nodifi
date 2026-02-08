<?php

declare(strict_types=1);

use App\Crm\Deals\Http\Controllers\GetIntroducerUsersController;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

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

    actingAs($this->user);
});

describe(GetIntroducerUsersController::class, function () {
    it('returns users from the introducer organisation group', function () {
        $introducerGroup = Group::factory()->create();

        $introducerUser = User::factory()
            ->active()
            ->create([
                'first_name' => 'John',
                'last_name' => 'Introducer',
            ]);
        $introducerUser->groups()->attach($introducerGroup);

        $introducerOrganisation = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
            ]);

        getJson(route('api.v2.deals.introducer-users', [
            'organisationId' => $introducerOrganisation->id,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('0', fn (AssertableJson $json) => $json
                    ->where('id', $introducerUser->id)
                    ->where('name', 'John Introducer')
                    ->has('email')
                )
            );
    });

    it('returns empty array when organisation has no introducer group', function () {
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => null,
            ]);

        getJson(route('api.v2.deals.introducer-users', [
            'organisationId' => $organisation->id,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['organisationId']);
    });

    it('validates organisationId is required', function () {
        getJson(route('api.v2.deals.introducer-users'))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['organisationId']);
    });

    it('validates organisationId must exist', function () {
        getJson(route('api.v2.deals.introducer-users', [
            'organisationId' => 'non-existent-id',
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['organisationId']);
    });

    it('validates organisationId must belong to the broker group', function () {
        $otherBrokerGroup = Group::factory()->newcrm()->create();
        $introducerGroup = Group::factory()->create();

        $otherOrganisation = Organisation::factory()
            ->ownedByBrokerGroup($otherBrokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
            ]);

        getJson(route('api.v2.deals.introducer-users', [
            'organisationId' => $otherOrganisation->id,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['organisationId']);
    });

    it('validates organisationId must have an introducer group', function () {
        $organisation = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => null,
            ]);

        getJson(route('api.v2.deals.introducer-users', [
            'organisationId' => $organisation->id,
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['organisationId']);
    });

    it('returns multiple users sorted by name', function () {
        $introducerGroup = Group::factory()->create();

        $userA = User::factory()->active()->create([
            'first_name' => 'Alice',
            'last_name' => 'Adams',
        ]);
        $userA->groups()->attach($introducerGroup);

        $userB = User::factory()->active()->create([
            'first_name' => 'Bob',
            'last_name' => 'Brown',
        ]);
        $userB->groups()->attach($introducerGroup);

        $userC = User::factory()->active()->create([
            'first_name' => 'Charlie',
            'last_name' => 'Clark',
        ]);
        $userC->groups()->attach($introducerGroup);

        $introducerOrganisation = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
            ]);

        getJson(route('api.v2.deals.introducer-users', [
            'organisationId' => $introducerOrganisation->id,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('0', fn (AssertableJson $json) => $json
                    ->where('name', 'Alice Adams')
                    ->etc()
                )
                ->has('1', fn (AssertableJson $json) => $json
                    ->where('name', 'Bob Brown')
                    ->etc()
                )
                ->has('2', fn (AssertableJson $json) => $json
                    ->where('name', 'Charlie Clark')
                    ->etc()
                )
            );
    });
});
