<?php

declare(strict_types=1);

use App\Crm\Deals\Http\Controllers\GetIntroducerOrganisationsController;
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

describe(GetIntroducerOrganisationsController::class, function () {
    it('returns introducer organisations for the broker group', function () {
        $introducerGroup = Group::factory()->create();

        $introducerOrganisation = Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
                'legal_name' => 'Test Introducer Pty Ltd',
                'business_name' => 'Test Introducer',
                'abn' => '12345678901',
            ]);

        getJson(route('api.v2.deals.introducer-organisations'))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 1)
                ->has('data.0', fn (AssertableJson $json) => $json
                    ->where('id', $introducerOrganisation->id)
                    ->has('name')
                    ->where('abn', '12345678901')
                )
                ->etc()
            );
    });

    it('does not return organisations without an introducer group', function () {
        Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => null,
            ]);

        getJson(route('api.v2.deals.introducer-organisations'))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 0)
                ->etc()
            );
    });

    it('does not return archived organisations', function () {
        $introducerGroup = Group::factory()->create();

        Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->archived()
            ->create([
                'introducer_group_id' => $introducerGroup->id,
            ]);

        getJson(route('api.v2.deals.introducer-organisations'))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 0)
                ->etc()
            );
    });

    it('can search introducer organisations by name', function () {
        $introducerGroup = Group::factory()->create();

        Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
                'legal_name' => 'Alpha Finance Pty Ltd',
                'business_name' => 'Alpha Finance',
            ]);

        Organisation::factory()
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
                'legal_name' => 'Beta Brokers Pty Ltd',
                'business_name' => 'Beta Brokers',
            ]);

        // display_name returns legal_name first if it exists
        getJson(route('api.v2.deals.introducer-organisations', ['search' => 'Alpha']))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 1)
                ->where('data.0.name', 'Alpha Finance Pty Ltd')
                ->etc()
            );
    });

    it('paginates the results', function () {
        $introducerGroup = Group::factory()->create();

        Organisation::factory(15)
            ->ownedByBrokerGroup($this->brokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
            ]);

        getJson(route('api.v2.deals.introducer-organisations', [
            'per_page' => 5,
            'page' => 1,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 5)
                ->etc()
            );

        getJson(route('api.v2.deals.introducer-organisations', [
            'per_page' => 5,
            'page' => 2,
        ]))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 5)
                ->etc()
            );
    });

    it('does not return introducer organisations from other broker groups', function () {
        $otherBrokerGroup = Group::factory()->newcrm()->create();
        $introducerGroup = Group::factory()->create();

        Organisation::factory()
            ->ownedByBrokerGroup($otherBrokerGroup)
            ->create([
                'introducer_group_id' => $introducerGroup->id,
            ]);

        getJson(route('api.v2.deals.introducer-organisations'))
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('data', 0)
                ->etc()
            );
    });
});
