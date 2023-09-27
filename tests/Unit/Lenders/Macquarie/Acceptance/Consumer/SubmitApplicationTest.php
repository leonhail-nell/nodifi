<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\Macquarie\Acceptance\Consumer;

use App\Lenders\Integrations\Macquarie\Enum\AssetSubtype;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Lenders\Integrations\Macquarie\Enum\Condition;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\ResidentialStatus;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Carbon\Carbon;
use Database\Seeders\Tests\MacquarieConsumerApplicationTestSeeder;
use Tests\Unit\Lenders\Macquarie\Acceptance\ActualSubmissionTest;

/**
 * These tests will hit lender sandbox environments.
 *
 * @group Slow
 * @group Lenders
 * @group SubmitApplication
 * @group SubmitApplicationRequests
 */
class SubmitApplicationTest extends ActualSubmissionTest
{
    protected Application $application;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2023-07-05');

        $this->seed(MacquarieConsumerApplicationTestSeeder::class);

        $this->application = Application::firstWhere('guid', MacquarieConsumerApplicationTestSeeder::APPLICATION_SECURED_MACQUARIE);
    }

    /**
     * @test
     */
    public function it_submits_individual_consumer_application(): void
    {
        $this->setupFake(__FUNCTION__);

        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $this->application->loan->update([
            'customer_discount_rate' => 0,
        ]);

        $this->application->purchases->first()->update([
            'condition' => (string) Condition::new(),
            'year_of_manufacture' => 2022,
            'purchase_known' => YesNo::yes(),
        ]);

        $this->assertSame($this->application->calculation->application_type, ApplicationType::consumerIndividual());
        $this->assertEquals(0, $this->application->loan->customer_discount_rate);

        $purchase = $this->application->purchases->first();

        $this->assertSame((string) Condition::new(), $purchase->condition);
        $this->assertSame(2022, $purchase->year_of_manufacture);
        $this->assertSame((string) YesNo::yes(), $purchase->purchase_known);

        $this->it_submits_the_application($this->application);
    }

    /**
     * @test
     */
    public function it_submits_nbs_consumer_application(): void
    {
        $this->setupFake(__FUNCTION__);

        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
        ])->save();

        $this->application->loan->update([
            'customer_discount_rate' => 0.50,
        ]);

        $this->application->purchases->first()->update([
            'purchase_known' => YesNo::yes(),
            'condition' => (string) Condition::used(),
        ]);

        $this->assertSame($this->application->calculation->application_type, ApplicationType::consumerIndividualNonBorrowingSpouse());
        $this->assertSame((string) ResidentialStatus::ownMortgaged(), ResidentialStatus::fromNodifi($this->application->primaryApplicant()->occupancies->first->isCurrent()->residential_situation)->value);
        $this->assertEquals(0.50, $this->application->loan->customer_discount_rate);

        $purchase = $this->application->purchases->first();

        $this->assertSame((string) YesNo::yes(), $purchase->purchase_known);
        $this->assertSame((string) Condition::used(), $purchase->condition);
        $this->assertNotNull($purchase->nvic);
        $this->assertNotNull($purchase->odometer);

        $this->it_submits_the_application($this->application);
    }

    /**
     * @test
     */
    public function it_submits_joint_consumer_application(): void
    {
        $this->setupFake(__FUNCTION__);

        $this->application->loan->update([
            'customer_discount_rate' => 1.00,
        ]);

        $this->application->purchases->first()->update([
            'purchase_known' => YesNo::no(),
        ]);

        $this->assertSame($this->application->calculation->application_type, ApplicationType::consumerJoint());
        $this->assertEquals(1.00, $this->application->loan->customer_discount_rate);
        $this->assertSame((string) YesNo::no(), $this->application->purchases->first()->purchase_known);
        $this->assertSame((string) LvrBand::bandA(), (string) $this->application->purchases->first()->lender->macquarie->lvrBand);

        $this->it_submits_the_application($this->application);
    }

    /**
     * @test
     */
    public function it_submits_individual_consumer_application_with_other_asset(): void
    {
        $this->setupFake(__FUNCTION__);

        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $this->application->purchases()->delete();

        $this->application->purchases()->save(
            Purchase::factory()->motorVehicle()->make([
                'condition' => (string) Condition::new(),
                'year_of_manufacture' => 2023,
                'nvic' => null,
                'purchase_known' => null,
                'lender' => [
                    'macquarie' => [
                        'assetSubtype' => AssetSubtype::motovCarsOtherCarsAu(),
                        'bodyType' => BodyType::hatch(),
                        'lvrBand' => LvrBand::bandA(),
                    ],
                ],
            ])
        );

        $this->application->loan->update([
            'customer_discount_rate' => -1.25,
        ]);

        $this->assertSame($this->application->calculation->application_type, ApplicationType::consumerIndividual());
        $this->assertEquals(-1.25, $this->application->loan->customer_discount_rate);

        $purchase = $this->application->purchases->first();

        $this->assertSame((string) Condition::new(), $purchase->condition);
        $this->assertNull($purchase->purchase_known);
        $this->assertNull($purchase->nvic);
        $this->assertSame(2023, $purchase->year_of_manufacture);

        $this->it_submits_the_application($this->application);
    }

    /**
     * @test
     */
    public function it_submits_nbs_consumer_application_with_other_asset(): void
    {
        $this->setupFake(__FUNCTION__);

        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividualNonBorrowingSpouse(),
        ])->save();

        $this->application->purchases()->delete();

        foreach ($this->application->people->reject->isSecondaryApplicant() as $people) {
            $people->occupancies->first->isCurrent()->update([
                'residential_situation' => 'Renter - Agent',
                'residential_category' => 'Renting',
            ]);
        }

        $this->application->purchases()->save(
            Purchase::factory()->motorVehicle()->make([
                'condition' => (string) Condition::new(),
                'year_of_manufacture' => 2023,
                'nvic' => null,
                'purchase_known' => null,
                'lender' => [
                    'macquarie' => [
                        'assetSubtype' => AssetSubtype::motovCarsOtherCarsAu(),
                        'bodyType' => BodyType::hatch(),
                        'lvrBand' => LvrBand::bandA(),
                    ],
                ],
            ])
        );

        $this->application->loan->update([
            'customer_discount_rate' => 1.25,
        ]);

        $this->assertSame($this->application->calculation->application_type, ApplicationType::consumerIndividualNonBorrowingSpouse());
        $this->assertEquals(1.25, $this->application->loan->customer_discount_rate);

        $purchase = $this->application->purchases->first();

        $this->assertSame((string) Condition::new(), $purchase->condition);
        $this->assertNull($purchase->purchase_known);
        $this->assertNull($purchase->nvic);
        $this->assertSame(2023, $purchase->year_of_manufacture);
        $this->assertNotNull($purchase->payout_amount);
        $this->assertNotNull($purchase->trade_in_amount);
        $this->assertNotNull($purchase->cash_deposit);
        $this->assertEquals(Money::make(3000), $this->application->loan->lender_submission_fields->balloon);

        $this->it_submits_the_application($this->application);
    }

    /**
     * @test
     * for Novated Lease
     */
    public function it_submits_individual_consumer_application_with_renting_as_residential_status(): void
    {
        $this->setupFake(__FUNCTION__);

        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $this->application->primaryApplicant()->occupancies->first->isCurrent()->update([
            'residential_situation' => 'Renter - Agent',
            'residential_category' => 'Renting',
        ]);

        $this->application->purchases()->update([
            'condition' => (string) Condition::used(),
        ]);

        $this->assertSame($this->application->calculation->application_type, ApplicationType::consumerIndividual());
        $this->assertSame((string) Condition::used(), $this->application->purchases->first()->condition);
        $this->assertTrue($this->application->primaryApplicant()->occupancies->first->isCurrent()->isRental());

        $this->it_submits_the_application($this->application);
    }

    /**
     * @test
     * for Novated Lease
     */
    public function it_submits_individual_consumer_application_with_own_mortgage_as_residential_status(): void
    {
        $this->setupFake(__FUNCTION__);

        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $this->application->primaryApplicant()->occupancies->first->isCurrent()->update([
            'residential_situation' => 'Mortgage - Owner Occupied',
            'residential_category' => 'Owner Occupied',
        ]);

        $this->application->purchases()->update([
            'condition' => (string) Condition::new(),
        ]);

        $purchase = $this->application->purchases->first();

        $this->assertSame($this->application->calculation->application_type, ApplicationType::consumerIndividual());
        $this->assertSame((string) Condition::new(), $purchase->condition);
        $this->assertTrue($this->application->primaryApplicant()->occupancies->first->isCurrent()->isMortgageOwnOutright());
        $this->assertNotNull($purchase->payout_amount);
        $this->assertNotNull($purchase->trade_in_amount);
        $this->assertNotNull($purchase->cash_deposit);
        $this->assertEquals(Money::make(3000), $this->application->loan->lender_submission_fields->balloon);

        $this->it_submits_the_application($this->application);
    }

    /**
     * @test
     */
    public function it_submits_individual_consumer_application_with_nvic_in_quote(): void
    {
        $this->setupFake(__FUNCTION__);

        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $this->assertNotNull($this->application->purchases->first()->nvic);

        $this->it_submits_the_application($this->application);
    }

    /**
     * @test
     */
    public function it_submits_individual_consumer_application_with_sale_type_dealer(): void
    {
        $this->setupFake(__FUNCTION__);

        $this->application->calculation->forceFill([
            'application_type' => (string) ApplicationType::consumerIndividual(),
        ])->save();

        $this->application->loan->update([
            'sale_type' => (string) SaleType::dealer(),
        ]);

        $this->assertSame((string) SaleType::dealer(), $this->application->loan->sale_type);

        $this->it_submits_the_application($this->application);
    }

    /** @test */
    public function it_can_submit_new_motor_vehicle_with_nvic(): void
    {
        $this->setupFake(__FUNCTION__);

        $purchase = $this->application->purchases->first();

        $purchase->update([
            'condition' => (string) Condition::new(),
            'nvic' => '06E719',
            'year_of_manufacture' => 2019,
            'odometer' => null,
            'variant' => null,
            'model' => null,
            'make' => null,
        ]);

        $this->it_submits_the_application($this->application);
    }
}
