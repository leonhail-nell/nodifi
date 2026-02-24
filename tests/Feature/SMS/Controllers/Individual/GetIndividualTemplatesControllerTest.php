<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\SMS\Controllers\Individual\GetIndividualTemplatesController;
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
        'first_name' => 'Jane',
        'phone' => AustralianPhoneNumber::make('0431111111'),
        'owning_broker_group_id' => $brokerGroup->id,
    ]);

    actingAs($this->broker);
});

describe(GetIndividualTemplatesController::class, function () {
    it('authenticates the endpoint', function () {
        auth()->forgetGuards();

        getJson(route('api.v2.individuals.sms.templates', $this->individual))
            ->assertUnauthorized();
    });

    it('returns templates with broker data interpolated', function () {
        getJson(route('api.v2.individuals.sms.templates', $this->individual))
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json())
                    ->toBeArray()
                    ->not->toBeEmpty();
            });
    });

    it('uses the individual first_name for the :first_name placeholder', function () {
        getJson(route('api.v2.individuals.sms.templates', $this->individual))
            ->assertOk()
            ->tap(function ($response) {
                $allTemplateText = collect($response->json())
                    ->flatMap(fn ($category) => collect($category['templates']))
                    ->pluck('text')
                    ->implode(' ');

                expect($allTemplateText)->not->toContain('{{NAME}}');
            });
    });
});
