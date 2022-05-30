<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Nodifi\Lixi\Actions\AssociateLivingExpenses;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class AssociateLivingExpensesTest extends TenantedTestCase
{
    /** @test */
    public function it_associates_living_expenses_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        AssociateLivingExpenses::make($traveler)->execute();

        $this->assertSame(1, $traveler->getApplication()->expenses()->where([
            'kind_id' => '11-16',
        ])->count());
    }

    /** @test */
    public function it_associates_living_expenses_with_an_applicant()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = FactoryHelpers::factory('applications')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $traveler->setFamResource(
            'Family_5163095',
            ($person = $application->people()->save(FactoryHelpers::factory('people')->make()))->getKey()
        );

        AssociateLivingExpenses::make($traveler)->execute();

        $this->assertSame(1, $person->expenses()->where([
            'kind_id' => '11-16',
        ])->count());
    }

    /** @test */
    public function it_handles_no_expense_details()
    {
        $traveler = LixiTraveler::make()->setApplication(
            FactoryHelpers::factory('applications')->create()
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

        AssociateLivingExpenses::make($traveler)->execute();

        $this->assertTrue($traveler->getApplication()->expenses()->doesntExist());
    }
}
