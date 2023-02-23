<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Nodifi\Lixi\Actions\AssociateRealEstateIncome;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateRealEstateIncomeTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_associates_real_estate_income()
    {
        Date::setTestNow('2022-06-28');

        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $traveler->setFamResource(
            'Address_6460339',
            ($address = $application->addresses()->save(factory(Address::class)->make()))->getKey()
        );

        $this->invokeAction(AssociateRealEstateIncome::class, $traveler);

        $this->assertTrue(
            $application->incomes()->where([
                'address_id' => $address->getKey(),
                'income_period' => 'Monthly',
                'income_situation' => 'Secondary',
                'investment_income' => 1083.00,
                'net_monthly_amount' => 1083.00,
                'start_date' => '2021-12-30',
            ])->exists()
        );
    }
}
