<?php

namespace Tests\Unit\Lixi\Type;

use App\Nodifi\Lixi\Resources\Types\PersonName;
use PHPUnit\Framework\TestCase;

/**
 * @group Lixi
 * @group Lixi-Type
 */
class PersonNameTest extends TestCase
{
    /** @test */
    public function it_can_identify_a_person_name(): void
    {
        $person = new PersonName([
            '@NameTitle' => 'Mr',
            '@FirstName' => 'Michael',
            '@MiddleNames' => 'Richard',
            '@Surname' => 'Dyrynda',
        ]);

        $this->assertSame('Mr Michael Richard Dyrynda', $person->name());
        $this->assertSame('Mr Michael Richard Dyrynda', (string) $person);
    }

    /** @test */
    public function it_prefers_known_as(): void
    {
        $person = new PersonName([
            '@NameTitle' => 'Mr',
            '@KnownAs' => 'Mike',
            '@FirstName' => 'Michael',
            '@MiddleNames' => 'Richard',
            '@Surname' => 'Dyrynda',
        ]);

        $this->assertSame('Mr Michael Richard Dyrynda', $person->name());
        $this->assertSame('Mr Michael Richard Dyrynda', (string) $person);
    }

    /** @test */
    public function it_handles_missing_fields(): void
    {
        $person = new PersonName([
            '@NameTitle' => 'Mr',
            '@FirstName' => 'Michael',
            '@Surname' => 'Dyrynda',
        ]);

        $this->assertSame('Mr Michael Dyrynda', $person->name());
        $this->assertSame('Mr Michael Dyrynda', (string) $person);
    }
}
