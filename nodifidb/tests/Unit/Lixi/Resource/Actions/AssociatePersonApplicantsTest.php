<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Application;
use App\Nodifi\Lixi\Actions\AssociatePersonApplicants;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociatePersonApplicantsTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_associates_person_applicants()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->state('with-loan')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        $this->assertTrue($traveler->getApplication()->people()->where([
            'kind_id' => '4-2',
            'first_name' => 'Kick',
            'last_name' => 'Butt',
            'marital_status' => 'Single',
            'date_of_birth' => '1991-08-10',
            'number_of_dependants' => 2,
            'age_of_dependants' => '7,6',
            'mobile_phone' => '0419845874',
            'email' => 'elliot.bloem+2@nodifi.com.au',
            'gender' => 'Other',
        ])->whereHas('parentParts', fn (Builder $q) => $q->where([
            'priority' => 1,
            'kind_id' => '3-2',
            'parent_partable_id' => $application->loan->getKey(),
            'parent_partable_type' => 'loans',
        ]))->exists());
    }

    /** @test */
    public function it_creates_a_people_record_if_no_person_applicant_resources_exist()
    {
        $fixture = $this->fixture('lixi/package/mycrm-2521440');
        Arr::forget($fixture, 'Package.Content.Application.PersonApplicant');

        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->state('with-loan')->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        $this->assertSame(1, $traveler->getApplication()->people()->where([
            'kind_id' => '4-2',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'priority' => 1,
            'kind_id' => '3-2',
            'parent_partable_id' => $application->loan->getKey(),
            'parent_partable_type' => 'loans',
        ]))->count());
    }

    /** @test */
    public function it_creates_a_people_record_if_person_applicant_is_null()
    {
        $fixture = $this->fixture('lixi/package/mycrm-2521440');
        Arr::set($fixture, 'Package.Content.Application.PersonApplicant', null);

        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->state('with-loan')->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        $this->assertSame(1, $traveler->getApplication()->people()->where([
            'kind_id' => '4-2',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'priority' => 1,
            'kind_id' => '3-2',
            'parent_partable_id' => $application->loan->getKey(),
            'parent_partable_type' => 'loans',
        ]))->count());
    }

    /** @test */
    public function it_creates_a_people_record_if_person_applicant_is_empty()
    {
        $fixture = $this->fixture('lixi/package/mycrm-2521440');
        Arr::set($fixture, 'Package.Content.Application.PersonApplicant', []);

        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->state('with-loan')->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        $this->assertSame(1, $traveler->getApplication()->people()->where([
            'kind_id' => '4-2',
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'priority' => 1,
            'kind_id' => '3-2',
            'parent_partable_id' => $application->loan->getKey(),
            'parent_partable_type' => 'loans',
        ]))->count());
    }

    /** @test */
    public function it_does_create_a_people_record_if_a_company_applicant_exists()
    {
        $fixture = $this->fixture('lixi/package/mycrm-2521439');
        Arr::forget($fixture, 'Package.Content.Application.PersonApplicant');

        $traveler = LixiTraveler::make()->setApplication(
            factory(Application::class)->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        $this->assertSame(1, $traveler->getApplication()->people()->count());
    }

    /** @test */
    public function it_associates_proof_of_identity()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->state('with-loan')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        $this->assertTrue($traveler->getApplication()->people()->where([
            'kind_id' => '4-2',
            'medicare_number' => '1234567891',
            'drivers_licence_number' => 'BT12234',
            'drivers_licence_state' => 'South Australia',
            'drivers_licence_card_number' => null,
            'drivers_licence_expiry' => '2023-11-03',
            'passport_number' => '987665',
            'passport_expiry' => '2022-09-07',
        ])->whereHas('parentParts', fn (Builder $q) => $q->where([
            'priority' => 1,
            'kind_id' => '3-2',
            'parent_partable_id' => $application->loan->getKey(),
            'parent_partable_type' => 'loans',
        ]))->exists());
    }

    /** @test */
    public function it_correctly_sets_applicant_parts()
    {
        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->state('with-loan')->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-trust-applicants')));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        $this->assertSame(3, $application->people()->count());

        $this->assertTrue(
            $application->people()->where([
                'first_name' => 'Elliot',
                'last_name' => 'Bloem',
            ])->whereHas('parentParts', fn ($q) => $q->where([
                'kind_id' => '3-2',
                'priority' => 1,
            ]))->exists()
        );

        $this->assertTrue(
            $application->people()->where([
                'first_name' => 'Anjelica',
                'last_name' => 'Bloem',
            ])->whereHas('parentParts', fn ($q) => $q->where([
                'kind_id' => '3-6',
                'priority' => 2,
            ]))->exists()
        );

        $this->assertTrue(
            $application->people()->where([
                'first_name' => 'Testing',
                'last_name' => 'Test',
            ])->whereHas('parentParts', fn ($q) => $q->where([
                'kind_id' => null,
                'priority' => 3,
            ]))->exists()
        );
    }

    /** @test */
    public function it_correctly_sorts_applicants_by_primary_when_out_of_order()
    {
        $package = $this->fixture('lixi/package/mycrm-trust-applicants');

        Arr::set($package, 'Package.Content.Application.PersonApplicant.0.@PrimaryApplicant', 'No');
        Arr::set($package, 'Package.Content.Application.PersonApplicant.1.@PrimaryApplicant', 'Yes');

        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->state('with-loan')->create()
        )->setLixiPackage(LixiPackage::make($package));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        $this->assertSame(3, $application->people()->count());

        $this->assertTrue(
            $application->people()->where([
                'first_name' => 'Anjelica',
                'last_name' => 'Bloem',
            ])->whereHas('parentParts', fn ($q) => $q->where([
                'kind_id' => '3-2',
                'priority' => 1,
            ]))->exists()
        );

        $this->assertTrue(
            $application->people()->where([
                'first_name' => 'Elliot',
                'last_name' => 'Bloem',
            ])->whereHas('parentParts', fn ($q) => $q->where([
                'kind_id' => '3-6',
                'priority' => 2,
            ]))->exists()
        );

        $this->assertTrue(
            $application->people()->where([
                'first_name' => 'Testing',
                'last_name' => 'Test',
            ])->whereHas('parentParts', fn ($q) => $q->where([
                'kind_id' => null,
                'priority' => 3,
            ]))->exists()
        );
    }

    /** @test */
    public function it_picks_the_first_applicant_when_nobody_is_primary()
    {
        $package = $this->fixture('lixi/package/mycrm-trust-applicants');

        Arr::set($package, 'Package.Content.Application.PersonApplicant.0.@PrimaryApplicant', 'No');

        shuffle($package['Package']['Content']['Application']['PersonApplicant']);

        [$first, $second, $third] = Arr::get($package, 'Package.Content.Application.PersonApplicant');

        $traveler = LixiTraveler::make()->setApplication(
            $application = factory(Application::class)->state('with-loan')->create()
        )->setLixiPackage(LixiPackage::make($package));

        $this->invokeAction(AssociatePersonApplicants::class, $traveler);

        $this->assertSame(3, $application->people()->count());

        $this->assertTrue(
            $application->people()->where([
                'first_name' => $first['PersonName']['@FirstName'],
                'last_name' => $first['PersonName']['@Surname'],
            ])->whereHas('parentParts', fn ($q) => $q->where([
                'kind_id' => '3-2',
                'priority' => 1,
            ]))->exists()
        );

        $this->assertTrue(
            $application->people()->where([
                'first_name' => $second['PersonName']['@FirstName'],
                'last_name' => $second['PersonName']['@Surname'],
            ])->whereHas('parentParts', fn ($q) => $q->where([
                'kind_id' => '3-6',
                'priority' => 2,
            ]))->exists()
        );

        $this->assertTrue(
            $application->people()->where([
                'first_name' => $third['PersonName']['@FirstName'],
                'last_name' => $third['PersonName']['@Surname'],
            ])->whereHas('parentParts', fn ($q) => $q->where([
                'kind_id' => null,
                'priority' => 3,
            ]))->exists()
        );
    }
}
