<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Enum\Kinds\Person;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;
use Tests\TestCase;

class RelatedPersonTest extends TestCase
{
    /** @test */
    public function it_can_get_the_related_person_name(): void
    {
        $person = new RelatedPerson([
            'PersonName' => [
                '@FirstName' => 'Michael',
                '@Surname' => 'Dyrynda',
            ],
        ]);

        $this->assertSame('Michael Dyrynda', $person->name());
    }

    /** @test */
    public function it_can_map_a_related_person_to_nodifi()
    {
        $person = new RelatedPerson([
            'Contact' => [
                '@Email' => 'related.person@nodifi.test',
                'Mobile' => [
                    '@Number' => '61498765432',
                ],
            ],
            'PersonName' => [
                '@FirstName' => 'Related',
                '@Surname' => 'Person',
            ],
        ]);

        $this->assertEqualsCanonicalizing([
            'kind_id' => Person::individual()->value,
            'first_name' => 'Related',
            'middle_name' => null,
            'last_name' => 'Person',
            'mobile_phone' => '0498765432',
            'other_phone' => null,
            'email' => 'related.person@nodifi.test',
        ], $person->toNodifi());
    }
}
