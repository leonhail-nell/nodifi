<?php

namespace Tests\Unit\Lixi\Resource\Actions;

use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use App\Nodifi\Lixi\Actions\AssociateDefaultPerson;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Arr;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group Lixi
 * @group Lixi-Action
 */
class AssociateDefaultPersonTest extends TenantedTestCase
{
    use InvokesActions;

    /** @test */
    public function it_does_not_add_a_person_if_one_already_exists()
    {
        $fixture = $this->fixture('lixi/package/mycrm-2521440');

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $application->people()->create();

        $this->invokeAction(AssociateDefaultPerson::class, $traveler);

        $this->assertSame(1, $application->people()->count());
    }

    /** @test */
    public function it_creates_a_people_record_if_no_person_applicant_resources_exist()
    {
        $fixture = $this->fixture('lixi/package/mycrm-2521440');
        Arr::forget($fixture, 'Package.Content.Application.PersonApplicant');

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociateDefaultPerson::class, $traveler);

        $this->assertSame(1, $traveler->getApplication()->people()->where([
            'kind_id' => (string) PersonKind::individual(),
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'priority' => 1,
            'kind_id' => (string) Part::applicant(),
            'parent_partable_id' => $application->loan->getKey(),
            'parent_partable_type' => 'loans',
        ]))->count());
    }

    /** @test */
    public function it_creates_a_people_record_if_person_applicant_is_null()
    {
        $fixture = $this->fixture('lixi/package/mycrm-2521440');
        Arr::set($fixture, 'Package.Content.Application.PersonApplicant', null);
        Arr::set($fixture, 'Package.Content.Application.CompanyApplicant', null);

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociateDefaultPerson::class, $traveler);

        $this->assertSame(1, $traveler->getApplication()->people()->where([
            'kind_id' => (string) PersonKind::individual(),
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'priority' => 1,
            'kind_id' => (string) Part::applicant(),
            'parent_partable_id' => $application->loan->getKey(),
            'parent_partable_type' => 'loans',
        ]))->count());
    }

    /** @test */
    public function it_creates_a_people_record_if_person_applicant_is_empty()
    {
        $fixture = $this->fixture('lixi/package/mycrm-2521440');
        Arr::set($fixture, 'Package.Content.Application.PersonApplicant', []);
        Arr::set($fixture, 'Package.Content.Application.CompanyApplicant', []);

        $traveler = LixiTraveler::make()->setApplication(
            $application = Application::factory()->withLoan()->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociateDefaultPerson::class, $traveler);

        $this->assertSame(1, $traveler->getApplication()->people()->where([
            'kind_id' => (string) PersonKind::individual(),
        ])->whereHas('parentParts', fn ($q) => $q->where([
            'priority' => 1,
            'kind_id' => (string) Part::applicant(),
            'parent_partable_id' => $application->loan->getKey(),
            'parent_partable_type' => 'loans',
        ]))->count());
    }
}
