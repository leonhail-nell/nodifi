<?php

declare(strict_types=1);

use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\LivingExpense;
use App\Models\Application\Person;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns living expense data for a person', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->people()->save(
        $person = Person::factory()->create()
    );

    Passport::actingAs($actor);

    $person->expenses()->saveMany([
        Expense::factory()
            ->has(LivingExpense::factory()->quarterlyElectricity())
            ->livingExpenses()
            ->create(),
    ]);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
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

    $application->people()->save(
        $person = Person::factory()->create()
    );

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.people.expenses.living', [
        'application' => $application->guid,
        'person' => $person->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(LivingExpenseData::class);

            expect($response->json())
                ->total->value->toBe('0.00')
                ->gas->value->toBe('0.00');
        });
});
