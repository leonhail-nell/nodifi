<?php

declare(strict_types=1);

use App\Actions\Scenarios\ListScenarios;
use App\Data\Scenarios\ScenarioData;
use App\Http\Requests\Pages\Scenarios\ListScenariosRequest;
use App\Models\Application\Application;
use Spatie\LaravelData\PaginatedDataCollection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Scenarios');

beforeEach(function () {
    Date::setTestNow('2028-01-01');

    $this->action = $this->app->get(ListScenarios::class);

    $this->request = $this->app->get(ListScenariosRequest::class)
        ->setUserResolver(fn () => $this->resolveActor('admin'));
});

it('lists scenarios', function () {
    Application::factory()->scenario()->owned()->count(5)->create();
    Application::factory()->owned()->count(5)->create();

    $scenarios = $this->action->__invoke($this->request);

    expect($scenarios)->toBeInstanceOf(PaginatedDataCollection::class);
    expect($scenarios)->toHaveCount(5);
    expect($scenarios->items()->items()[0])->toBeInstanceOf(ScenarioData::class);
});

it('filters scenarios', function () {
    Application::factory()->scenario()->owned()->count(5)->create();
    Application::factory()->scenario()->owned()->create()
        ->leads()
        ->first()
        ->update([
            'name' => 'foobarbaz',
        ]);

    $scenarios = $this->action->__invoke(tap($this->request)->initialize([
        'filter' => 'BAR',
    ]));

    expect($scenarios)->toBeInstanceOf(PaginatedDataCollection::class);
    expect($scenarios)->toHaveCount(1);
    expect($scenarios->items()->items()[0])->toBeInstanceOf(ScenarioData::class);
});

it('filters by user', function () {
    Application::factory()->scenario()->owned()->count(5)->create();
    Application::factory()
        ->scenario()
        ->create([
            'owner_user_id' => $this->resolveActor('admin')->id,
        ]);

    $scenarios = $this->action->__invoke(tap($this->request)->initialize([
        'user' => $this->resolveActor('admin')->id,
    ]));

    expect($scenarios)->toBeInstanceOf(PaginatedDataCollection::class);
    expect($scenarios)->toHaveCount(1);
    expect($scenarios->items()->items()[0])->toBeInstanceOf(ScenarioData::class);
});

it('sorts scenarios', function () {
    Application::factory()->scenario()->owned()->create([
        'created_at' => Date::create(2012, 1, 1),
    ]);
    Application::factory()->scenario()->owned()->create([
        'created_at' => Date::create(2012, 1, 2),
    ]);

    $scenarios = $this->action->__invoke(tap($this->request)->initialize([
        'sort' => 'created_at',
        'order' => -1,
    ]));

    expect($scenarios)->toBeInstanceOf(PaginatedDataCollection::class);
    expect($scenarios)->toHaveCount(2);
    expect($scenarios->items()->items()[0])->toBeInstanceOf(ScenarioData::class);
    expect($scenarios->items()->items()[0]->createdAt)->toEqual(Date::create(2012, 1, 2));

    $scenarios = $this->action->__invoke(tap($this->request)->initialize([
        'sort' => 'created_at',
        'order' => 1,
    ]));

    expect($scenarios)->toBeInstanceOf(PaginatedDataCollection::class);
    expect($scenarios)->toHaveCount(2);
    expect($scenarios->items()->items()[0])->toBeInstanceOf(ScenarioData::class);
    expect($scenarios->items()->items()[0]->createdAt)->toEqual(Date::create(2012, 1, 1));
});
