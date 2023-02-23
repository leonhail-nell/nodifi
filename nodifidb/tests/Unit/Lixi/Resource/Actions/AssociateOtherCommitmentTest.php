<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Lixi\Actions\AssociateOtherCommitments;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateOtherCommitmentTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_associates_other_commitments_with_an_application()
    {
        $traveler = LixiTraveler::make()->setApplication(
            factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        // When associating other commitments, it should add to existing items
        $traveler->getApplication()->expenses()->create([
            'kind_id' => '11-16',
            'living_family_maintenance' => 50.00,
            'payment_frequency' => 'Monthly',
            'payment_amount' => 50.00,
        ]);

        $this->invokeAction(AssociateOtherCommitments::class, $traveler);

        $this->assertSame(1, $traveler->getApplication()->expenses()->where([
            'kind_id' => '11-16',
            'living_family_maintenance' => 100.00,
            'payment_frequency' => 'Monthly',
            'payment_amount' => 100.00,
        ])->count());
    }

    /** @test */
    public function it_associates_other_commitments_with_an_applicant()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $traveler->setFamResource(
            'Family_5163095',
            ($person = $application->people()->save(factory(Person::class)->make()))->getKey()
        );

        $this->invokeAction(AssociateOtherCommitments::class, $traveler);

        $this->assertSame(1, $person->expenses()->where([
            'kind_id' => '11-16',
            'payment_frequency' => 'Monthly',
            'payment_amount' => 50.00,
        ])->whereHas('people', fn ($q) => $q->where('expenseable_id', $person->getKey()))->count());
    }

    /** @test */
    public function it_associates_rent_and_board_correctly()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-139e55a5-88a7-47da-9acc-791154740d5e-rent-and-board')));

        $traveler->setFamResource(
            'Family_5163228',
            ($person1 = $application->people()->save(factory(Person::class)->make()))->getKey()
        );

        $traveler->setFamResource(
            'Family_6666666',
            ($person2 = $application->people()->save(factory(Person::class)->make()))->getKey()
        );

        $this->invokeAction(AssociateOtherCommitments::class, $traveler);

        // person 1 is wholly responsible for rent
        $this->assertTrue(
            $application
                ->expenses()->where([
                    'kind_id' => '11-8',
                    'payment_frequency' => 'Monthly',
                    'payment_amount' => 7.00,
                ])
                ->whereHas('people', fn ($q) => $q->whereIn('expenseable_id', [$person1->getKey(), $person2->getKey()]), 1)
                ->exists()
        );

        // Both applicants are responsible for the board expense
        $this->assertTrue(
            $application
                ->expenses()->where([
                    'kind_id' => '11-3',
                    'payment_frequency' => 'Monthly',
                    'payment_amount' => 28.00,
                ])
                ->with('people')
                ->whereHas('people', fn ($q) => $q->whereIn('expenseable_id', [$person1->getKey(), $person2->getKey()]), 2)
                ->exists()
        );
    }
}
