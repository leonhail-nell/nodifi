<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Http\Response;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
);

beforeEach(function () {
    Passport::actingAs($this->resolveActor('admin'));

    config(['features.create_living_expense.enabled' => true]);
});

it('creates living expenses record if expense is created', function () {
    $application = Application::factory()->create();

    $this
        ->withResourceType('expenses')
        ->doCreate([
            'type' => 'expenses',
            'attributes' => [
                'living-food-and-clothing' => 15.00,
                'living-transport' => 20.00,
                'living-utilities-and-rates' => 30.00,
                'living-lifestyle' => 100.00,
                'living-tv-and-communications' => 10.00,
                'living-child-care-fees' => 0,
                'living-family-maintenance' => 11.00,
                'living-insurance' => 200.00,
                'living-education' => 10.00,
                'living-other-living-expenses' => 300.00,
            ],
            'relationships' => [
                'application' => [
                    'data' => [
                        'type' => 'applications',
                        'id' => (string) $application->getKey(),
                    ],
                ],
                'kind' => [
                    'data' => [
                        'type' => 'kinds',
                        'id' => ExpenseKind::livingExpenses()->value,
                    ],
                ],
            ],
        ])
        ->tap(function (TestResponse $response) {
            expect(Expense::find($response->json('data.id'))->livingExpenses->toArray())
                ->toHaveCount(0);
        })
        ->assertStatus(Response::HTTP_CREATED);
});

it('will not create living expenses record', function () {
    $expense = Expense::factory()->withApplication()->create();

    $this
        ->withResourceType('expenses')
        ->doUpdate([
            'type' => 'expenses',
            'id' => (string) $expense->getKey(),
            'attributes' => [
                'living-food-and-clothing' => 15.00,
                'living-transport' => 20.00,
            ],
        ])
        ->assertOk();

    expect($expense->fresh()->livingExpenses)->toHaveCount(0);
});
