<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Lixi\Actions\AssociateLivingExpenses;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

it('associates living expenses with an application', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    expect($traveler->getApplication()->expenses()->where([
        'kind_id' => '11-16',
        'payment_frequency' => 'Monthly',
        'payment_amount' => 5468.32,
    ])->count())->toBe(1);
});

it('associates living expenses with an applicant', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

    $traveler->setFamResource(
        'Family_5163095',
        ($person = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    expect($application
        ->expenses()->where([
            'kind_id' => '11-16',
            'payment_frequency' => 'Monthly',
            'payment_amount' => 5468.32,
        ])
        ->whereHas('people', fn ($q) => $q->where('expenseable_id', $person->getKey()))
        ->exists())->toBeTrue();
});

it('associates living expenses with all applicants', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-b7cd9129-6f0a-47a8-b2a8-d53dcccdb8aa-multiple-applicant-expenses')));

    $traveler->setFamResource(
        'Family_7635048',
        ($person1 = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $traveler->setFamResource(
        'Family_7642234',
        ($person2 = $application->people()->save(Person::factory()->make()))->getKey()
    );

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    expect($application
        ->expenses()->where([
            'kind_id' => '11-16',
            'payment_frequency' => 'Monthly',
        ])
        ->whereHas('people', fn ($q) => $q->whereIn('expenseable_id', [$person1->getKey(), $person2->getKey()]), 2)
        ->exists())->toBeTrue();
});

it('handles no expense details', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make([
        'Package' => [
            'Content' => [
                'Application' => [
                    'Household' => [
                        [
                            'ExpenseDetails' => [],
                            'OtherCommitment' => [],
                        ],
                    ],
                ],
            ],
        ],
    ]));

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    expect($traveler->getApplication()->expenses()->doesntExist())->toBeTrue();
});

it('handles no category details', function () {
    $traveler = LixiTraveler::make()->setApplication(
        Application::factory()->create()
    )->setLixiPackage(LixiPackage::make([
        'Package' => [
            'Content' => [
                'Application' => [
                    'Household' => [
                        [
                            'ExpenseDetails' => [
                                'LivingExpense' => [
                                    [
                                        '@Amount' => 1200.00,
                                        '@Frequency' => 'Yearly',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ]));

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    $expenses = $traveler->getApplication()->expenses()->get();

    expect($expenses)->toHaveCount(1);

    tap($expenses->first(), function (Expense $expense) {
        expect($expense->payment_amount)->toBe(null);
    });
});

it('increments existing living expense records of the same kind', function () {
    $traveler = LixiTraveler::make()->setApplication(
        $application = Application::factory()->create()
    )->setLixiPackage(LixiPackage::make([
        'Package' => [
            'Content' => [
                'Application' => [
                    'Household' => [
                        [
                            'ExpenseDetails' => [
                                'LivingExpense' => [
                                    [
                                        '@Category' => 'Other',
                                        '@Amount' => 1200.00,
                                        '@Frequency' => 'Yearly',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ]));

    $application->expenses()->create([
        'kind_id' => '11-16',
        'living_other_living_expenses' => 100.00,
        'payment_amount' => 100.00,
    ]);

    $this->invokeAction(AssociateLivingExpenses::class, $traveler);

    $expenses = $traveler->getApplication()->expenses()->get();

    expect($expenses)->toHaveCount(1);

    tap($expenses->first(), function (Expense $expense) {
        expect($expense->living_other_living_expenses)->toBe(200.00);
        expect($expense->payment_amount)->toBe(200.00);
        expect($expense->payment_frequency)->toBe('Monthly');
    });
});
