<?php

declare(strict_types=1);

use App\Actions\Applications\GetSelectedRole;
use App\Enums\Applications\RoleType;
use App\Http\Requests\Pages\Applications\RolesPageRequest;
use App\Models\Application\Application;
use Illuminate\Support\Collection;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

beforeEach(function () {
    $this->action = $this->app->get(GetSelectedRole::class);

    $this->request = $this->app->get(RolesPageRequest::class);

    $this->application = Application::factory()->commercialEntity()->create();
});

it('returns null when selected type is missing', function () {
    $this->request->merge(['selected' => ['id' => '1']]);

    $result = ($this->action)($this->request, $this->application);

    expect($result)->toBeNull();
});

it('returns null when selected id is missing', function () {
    $this->request->merge(['selected' => ['type' => RoleType::Person->value]]);

    $result = ($this->action)($this->request, $this->application);

    expect($result)->toBeNull();
});

it('returns null with invalid selected id', function () {
    $this->request->merge(['selected' => ['type' => RoleType::Person->value, 'id' => 'invalid_id']]);

    $result = ($this->action)($this->request, $this->application);

    expect($result)->toBeNull();
});

it('returns null with invalid selected type', function () {
    $this->request->merge(['selected' => ['type' => 'invalid_type', $this->application->people->first()->id]]);

    $result = ($this->action)($this->request, $this->application);

    expect($result)->toBeNull();
});

it('returns correct structure from person data', function () {
    $this->request->merge(['selected' => ['type' => RoleType::Person->value, 'id' => $this->application->people->first()->id]]);

    $result = ($this->action)($this->request, $this->application);

    expect($result)->toBeInstanceOf(Collection::class);
    expect($result)->toHaveKey('incomes');
    expect($result)->toHaveKey('occupancies');
    expect($result)->toHaveKey('details');

    expect($result)->toHaveKey('assets');
    expect($result['assets'])->toBeInstanceOf(Collection::class);
    expect($result['assets']->first())->toHaveKey('people');
    expect($result['assets']->first())->toHaveKey('liabilities');
    expect($result['assets']->first())->toHaveKey('expenses');

    expect($result)->toHaveKey('liabilities');
    expect($result['liabilities'])->toBeInstanceOf(Collection::class);
    expect($result['liabilities']->first())->toHaveKey('people');
    expect($result['liabilities']->first())->toHaveKey('expenses');

    expect($result)->toHaveKey('expenses');
    expect($result['expenses'])->toBeInstanceOf(Collection::class);
    expect($result['expenses']->first())->toHaveKey('people');

    expect($result)->toHaveKey('totalExpenses');
});

it('returns correct structure from business data', function () {
    $this->request->merge(['selected' => ['type' => RoleType::Business->value, 'id' => $this->application->businesses->first()->id]]);

    $result = ($this->action)($this->request, $this->application);

    expect($result)->toBeInstanceOf(Collection::class);
    expect($result)->toHaveKey('incomes');
    expect($result)->toHaveKey('details');

    expect($result)->toHaveKey('assets');
    expect($result['assets'])->toBeInstanceOf(Collection::class);
    expect($result['assets']->first())->toHaveKey('people');
    expect($result['assets']->first())->toHaveKey('liabilities');
    expect($result['assets']->first())->toHaveKey('expenses');

    expect($result)->toHaveKey('liabilities');
    expect($result['liabilities'])->toBeInstanceOf(Collection::class);
    expect($result['liabilities']->first())->toHaveKey('people');
    expect($result['liabilities']->first())->toHaveKey('expenses');

    expect($result)->toHaveKey('expenses');
    expect($result['expenses'])->toBeInstanceOf(Collection::class);
    expect($result['expenses']->first())->toHaveKey('people');
});
