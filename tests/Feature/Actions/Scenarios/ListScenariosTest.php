<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Scenarios;

use App\Actions\Scenarios\ListScenarios;
use App\Data\Scenarios\ScenarioData;
use App\Http\Requests\Pages\Scenarios\ListScenariosRequest;
use App\Models\Application\Application;
use Date;
use Spatie\LaravelData\PaginatedDataCollection;
use Tests\TenantedTestCase;

/**
 * @group Scenarios
 */
class ListScenariosTest extends TenantedTestCase
{
    private ListScenarios $action;

    private ListScenariosRequest $request;

    public function setUp(): void
    {
        parent::setUp();

        Date::setTestNow('2028-01-01');

        $this->action = $this->app->get(ListScenarios::class);

        $this->request = $this->app->get(ListScenariosRequest::class)
            ->setUserResolver(fn () => $this->resolveActor('admin'));
    }

    /** @test */
    public function it_lists_scenarios()
    {
        Application::factory()->scenario()->owned()->count(5)->create();
        Application::factory()->owned()->count(5)->create();

        $scenarios = $this->action->__invoke($this->request);

        $this->assertInstanceOf(PaginatedDataCollection::class, $scenarios);
        $this->assertCount(5, $scenarios);
        $this->assertInstanceOf(ScenarioData::class, $scenarios->items()->items()[0]);
    }

    /** @test */
    public function it_filters_scenarios()
    {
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

        $this->assertInstanceOf(PaginatedDataCollection::class, $scenarios);
        $this->assertCount(1, $scenarios);
        $this->assertInstanceOf(ScenarioData::class, $scenarios->items()->items()[0]);
    }

    /** @test */
    public function it_filters_by_user()
    {
        Application::factory()->scenario()->owned()->count(5)->create();
        Application::factory()
            ->scenario()
            ->create([
                'owner_user_id' => $this->resolveActor('admin')->id,
            ]);

        $scenarios = $this->action->__invoke(tap($this->request)->initialize([
            'user' => $this->resolveActor('admin')->id,
        ]));

        $this->assertInstanceOf(PaginatedDataCollection::class, $scenarios);
        $this->assertCount(1, $scenarios);
        $this->assertInstanceOf(ScenarioData::class, $scenarios->items()->items()[0]);
    }

    /** @test */
    public function it_sorts_scenarios()
    {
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

        $this->assertInstanceOf(PaginatedDataCollection::class, $scenarios);
        $this->assertCount(2, $scenarios);
        $this->assertInstanceOf(ScenarioData::class, $scenarios->items()->items()[0]);
        $this->assertEquals(Date::create(2012, 1, 2), $scenarios->items()->items()[0]->created_at);

        $scenarios = $this->action->__invoke(tap($this->request)->initialize([
            'sort' => 'created_at',
            'order' => 1,
        ]));

        $this->assertInstanceOf(PaginatedDataCollection::class, $scenarios);
        $this->assertCount(2, $scenarios);
        $this->assertInstanceOf(ScenarioData::class, $scenarios->items()->items()[0]);
        $this->assertEquals(Date::create(2012, 1, 1), $scenarios->items()->items()[0]->created_at);
    }
}
