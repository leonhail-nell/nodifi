<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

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
}
