<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

it('deletes an asset along with its liabilities, expenses', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::investmentProperty(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    FinancialObject::from($asset)
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => Kinds\Liability::mortgageInvestment(),
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => Kinds\Expense::mortgageInvestment(),
            ])
        )
        ->addLiability(
            liability: Liability::factory()->create([
                'kind_id' => Kinds\Liability::mortgageInvestment(),
            ]),
            attachedExpense: Expense::factory()->create([
                'kind_id' => Kinds\Expense::mortgageInvestment(),
            ])
        )
        ->addIncome(
            Income::factory()->create([
                'kind_id' => Kinds\Income::rentalIncome(),
            ])
        )
        ->attachParties([
            Person::factory()->create(),
            Person::factory()->create(),
        ])
        ->attachApplication($application);

    Passport::actingAs($actor);

    deleteJson(route('api.v2.applications.forms.assets-liabilities.assets.destroy', [
        'application' => $application->guid,
        'asset' => $asset->id,
    ]))
        ->assertNoContent();

    expect(Person::count())->toBe(2);
    expect(Asset::count())->toBe(0);
    expect(Liability::count())->toBe(0);
    expect(Expense::count())->toBe(0);
    expect(Income::count())->toBe(0);
});

it('deletes a lone asset', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::investmentProperty(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    Passport::actingAs($actor);

    deleteJson(route('api.v2.applications.forms.assets-liabilities.assets.destroy', [
        'application' => $application->guid,
        'asset' => $asset->id,
    ]))
        ->assertNoContent();

    expect(Asset::count())->toBe(0);
});
