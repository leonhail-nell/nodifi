<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Commercial\Entities;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Director;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Partner;
use App\Lenders\Integrations\FinanceOne\Enum\ContactMethods;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\Commercial\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
class PartnerTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_partner()
    {
        $partner = Partner::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $partner,
                ['residential.postal.address']
            )
        );
    }

    /** @test */
    public function it_correctly_maps_the_partners_income()
    {
        $partner = Partner::fromPerson($this->application->getPrimaryPerson());

        $this->assertEquals(142, $partner->employment->standardEmployments->current->unemployed[0]->duration);
    }

    /** @test */
    public function it_correctly_maps_the_partner_without_previous_address()
    {
        $partner = Director::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertEmpty(data_get($partner, 'residential.previous'));
    }

    /** @test */
    public function it_correctly_maps_the_partners_contact_methods()
    {
        $partner = Director::fromPerson($this->application->getPrimaryPerson());

        $this->assertSame(ContactMethods::mobilePhone(), $partner->personal->contactMethods[0]->type);
        $this->assertEquals('0413688492', $partner->personal->contactMethods[0]->value);
    }
}
