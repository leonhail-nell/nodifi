<?php

declare(strict_types=1);

use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\LivingExpense;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns living expense data', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    $application->expenses()->saveMany([
        Expense::factory()->mortgageOwner()->create(),
        Expense::factory()->renterAgent()->create(),
        Expense::factory()
            ->has(LivingExpense::factory()->quarterlyElectricity())
            ->livingExpenses()
            ->create(),
    ]);

    getJson(route('api.v2.applications.forms.expenses.living', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->total->value->toBe('1000.00')
                ->electricity->value->toBe('118.94');
        });
});

it('handles no living expenses', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.expenses.living', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->total->value->toBe('0.00')
                ->gas->value->toBe('0.00');
        });
});
