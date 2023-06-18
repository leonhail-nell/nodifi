<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Commercial\Entities;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities\Director;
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
class DirectorTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_the_director()
    {
        $director = Director::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $director,
                ['residential.postal.address']
            )
        );
    }

    /** @test */
    public function it_correctly_maps_the_directors_income()
    {
        $director = Director::fromPerson($this->application->getPrimaryPerson());

        $this->assertEquals(141, $director->employment->standardEmployments->current->unemployed[0]->duration);
    }

    /** @test */
    public function it_correctly_maps_the_director_without_previous_address()
    {
        $director = Director::fromPerson($this->application->getPrimaryPerson())->toArray();

        $this->assertEmpty(data_get($director, 'residential.previous'));
    }

    /** @test */
    public function it_correctly_maps_the_directors_contact_methods()
    {
        $director = Director::fromPerson($this->application->getPrimaryPerson());

        $this->assertSame(ContactMethods::mobilePhone(), $director->personal->contactMethods[0]->type);
        $this->assertEquals('0413688492', $director->personal->contactMethods[0]->value);
    }
}
