<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Lixi\Actions\AssociateLivingExpenses;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateLivingExpensesTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_associates_living_expenses_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $this->invokeAction(AssociateLivingExpenses::class, $traveler);

        $this->assertSame(1, $traveler->getApplication()->expenses()->where([
            'kind_id' => '11-16',
            'payment_frequency' => 'Monthly',
            'payment_amount' => 5468.32,
        ])->count());
    }

    /** @test */
    public function it_associates_living_expenses_with_an_applicant()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $traveler->setFamResource(
            'Family_5163095',
            ($person = $application->people()->save(factory(Person::class)->make()))->getKey()
        );

        $this->invokeAction(AssociateLivingExpenses::class, $traveler);

        $this->assertTrue(
            $application
                ->expenses()->where([
                    'kind_id' => '11-16',
                    'payment_frequency' => 'Monthly',
                    'payment_amount' => 5468.32,
                ])
                ->whereHas('people', fn ($q) => $q->where('expenseable_id', $person->getKey()))
                ->exists()
        );
    }

    /** @test */
    public function it_associates_living_expenses_with_all_applicants()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-b7cd9129-6f0a-47a8-b2a8-d53dcccdb8aa-multiple-applicant-expenses')));

        $traveler->setFamResource(
            'Family_7635048',
            ($person1 = $application->people()->save(factory(Person::class)->make()))->getKey()
        );

        $traveler->setFamResource(
            'Family_7642234',
            ($person2 = $application->people()->save(factory(Person::class)->make()))->getKey()
        );

        $this->invokeAction(AssociateLivingExpenses::class, $traveler);

        $this->assertTrue(
            $application
                ->expenses()->where([
                    'kind_id' => '11-16',
                    'payment_frequency' => 'Monthly',
                ])
                ->whereHas('people', fn ($q) => $q->whereIn('expenseable_id', [$person1->getKey(), $person2->getKey()]), 2)
                ->exists()
        );
    }

    /** @test */
    public function it_handles_no_expense_details()
    {
        $traveler = LixiTraveler::make()->setApplication(
            factory(Application::class)->create()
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

        $this->assertTrue($traveler->getApplication()->expenses()->doesntExist());
    }

    /** @test */
    public function it_handles_no_category_details()
    {
        $traveler = LixiTraveler::make()->setApplication(
            factory(Application::class)->create()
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

        $this->assertCount(1, $expenses);

        tap($expenses->first(), function (Expense $expense) {
            $this->assertSame(null, $expense->payment_amount);
        });
    }

    /** @test */
    public function it_increments_existing_living_expense_records_of_the_same_kind()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->create()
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

        $this->assertCount(1, $expenses);

        tap($expenses->first(), function (Expense $expense) {
            $this->assertSame(200.00, $expense->living_other_living_expenses);
            $this->assertSame(200.00, $expense->payment_amount);
            $this->assertSame('Monthly', $expense->payment_frequency);
        });
    }
}
