<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Commercial\Entities;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Trustee;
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
class TrusteeTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_sole_trader()
    {
        $trustee = Trustee::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $trustee,
                ['residential.postal.address']
            )
        );
    }

    /** @test */
    public function it_correctly_maps_the_directors_contact_methods()
    {
        $trustee = Trustee::fromPerson($this->application->getPrimaryPerson());

        $this->assertSame(ContactMethods::mobilePhone(), $trustee->personal->contactMethods[0]->type);
        $this->assertEquals('0413688492', $trustee->personal->contactMethods[0]->value);
    }

    /** @test */
    public function it_correctly_maps_the_trustee_income()
    {
        $trustee = Trustee::fromPerson($this->application->getPrimaryPerson());

        $this->assertEquals(141, $trustee->employment->current->unemployed[0]->duration);
    }

    /** @test */
    public function it_correctly_maps_the_director_without_previous_address()
    {
        $director = Trustee::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertEmpty(data_get($director, 'residential.previous'));
    }

}
