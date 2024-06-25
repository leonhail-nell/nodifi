<?php

declare(strict_types=1);

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)->group('ApplicationForms');

it('returns an income', function () {
    $application = Application::factory()->withLoan()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $income = FinancialObject::empty()
        ->addIncome(Income::factory()
            ->currentPaygEmployment()
            ->for($application)
            ->hasAttached($person = Person::factory()
                ->for($application)
                ->create())
            ->create()
        )
        ->addAsset(Asset::factory()->create())
        ->addLiability(
            liability: Liability::factory()->create(),
            attachedExpense: Expense::factory()->create()
        )
        ->attachApplication($application)
        ->income->refresh();

    Passport::actingAs($actor);

    getJson(route('api.v2.applications.forms.incomes.applicants.incomes.show', [
        'application' => $application->guid,
        'person' => $person->id,
        'income' => $income->id,
    ]))
        ->assertOk()
        ->tap(function (TestResponse $response) {
            expect($response)->toHaveDataStructure(IncomeFormData::class);
        });
});
