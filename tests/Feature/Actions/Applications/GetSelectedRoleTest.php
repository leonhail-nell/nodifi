<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications;

use App\Actions\Applications\GetSelectedRole;
use App\Enums\Applications\RoleType;
use App\Http\Requests\Pages\Applications\RolesPageRequest;
use App\Models\Application\Application;
use Illuminate\Support\Collection;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class GetSelectedRoleTest extends TenantedTestCase
{
    private GetSelectedRole $action;

    private RolesPageRequest $request;

    private Application $application;

    public function setUp(): void
    {
        parent::setUp();

        $this->action = $this->app->get(GetSelectedRole::class);

        $this->request = $this->app->get(RolesPageRequest::class);

        $this->application = Application::factory()->commercialEntity()->create();
    }

    /**
     * @test
     */
    public function it_returns_null_when_selected_type_is_missing()
    {
        $this->request->merge(['selected' => ['id' => '1']]);

        $result = ($this->action)($this->request, $this->application);

        $this->assertNull($result);
    }

    /**
     * @test
     */
    public function it_returns_null_when_selected_id_is_missing()
    {
        $this->request->merge(['selected' => ['type' => RoleType::Person->value]]);

        $result = ($this->action)($this->request, $this->application);

        $this->assertNull($result);
    }

    /**
     * @test
     */
    public function it_returns_null_with_invalid_selected_id()
    {
        $this->request->merge(['selected' => ['type' => RoleType::Person->value, 'id' => 'invalid_id']]);

        $result = ($this->action)($this->request, $this->application);

        $this->assertNull($result);
    }

    /**
     * @test
     */
    public function it_returns_null_with_invalid_selected_type()
    {
        $this->request->merge(['selected' => ['type' => 'invalid_type', $this->application->people->first()->id]]);

        $result = ($this->action)($this->request, $this->application);

        $this->assertNull($result);
    }

    /**
     * @test
     */
    public function it_returns_correct_structure_from_person_data()
    {
        $this->request->merge(['selected' => ['type' => RoleType::Person->value, 'id' => $this->application->people->first()->id]]);

        $result = ($this->action)($this->request, $this->application);

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertArrayHasKey('incomes', $result);
        $this->assertArrayHasKey('occupancies', $result);
        $this->assertArrayHasKey('details', $result);

        $this->assertArrayHasKey('assets', $result);
        $this->assertInstanceOf(Collection::class, $result['assets']);
        $this->assertArrayHasKey('people', $result['assets']->first());
        $this->assertArrayHasKey('liabilities', $result['assets']->first());
        $this->assertArrayHasKey('expenses', $result['assets']->first());

        $this->assertArrayHasKey('liabilities', $result);
        $this->assertInstanceOf(Collection::class, $result['liabilities']);
        $this->assertArrayHasKey('people', $result['liabilities']->first());
        $this->assertArrayHasKey('expenses', $result['liabilities']->first());

        $this->assertArrayHasKey('expenses', $result);
        $this->assertInstanceOf(Collection::class, $result['expenses']);
        $this->assertArrayHasKey('people', $result['expenses']->first());

        $this->assertArrayHasKey('totalExpenses', $result);
    }

    /**
     * @test
     */
    public function it_returns_correct_structure_from_business_data()
    {
        $this->request->merge(['selected' => ['type' => RoleType::Business->value, 'id' => $this->application->businesses->first()->id]]);

        $result = ($this->action)($this->request, $this->application);

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertArrayHasKey('incomes', $result);
        $this->assertArrayHasKey('details', $result);

        $this->assertArrayHasKey('assets', $result);
        $this->assertInstanceOf(Collection::class, $result['assets']);
        $this->assertArrayHasKey('people', $result['assets']->first());
        $this->assertArrayHasKey('liabilities', $result['assets']->first());
        $this->assertArrayHasKey('expenses', $result['assets']->first());

        $this->assertArrayHasKey('liabilities', $result);
        $this->assertInstanceOf(Collection::class, $result['liabilities']);
        $this->assertArrayHasKey('people', $result['liabilities']->first());
        $this->assertArrayHasKey('expenses', $result['liabilities']->first());

        $this->assertArrayHasKey('expenses', $result);
        $this->assertInstanceOf(Collection::class, $result['expenses']);
        $this->assertArrayHasKey('people', $result['expenses']->first());
    }
}
