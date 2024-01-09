<?php

namespace Tests\Unit\Lixi\Resource\Mapping;

use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson\Contact;
use Tests\TestCase;

class ContactTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider preferredContactProvider
     */
    public function it_resolves_the_preferred_contact_number(string $preferredContact, string $number): void
    {
        $contact = new Contact([
            $preferredContact => [
                'number' => $number,
            ],
            'preferredContact' => $preferredContact,
        ]);

        $this->assertSame($number, $contact->number());
    }

    /**
     * @test
     *
     * @dataProvider preferredContactProvider
     */
    public function it_falls_back_to_when_preferred_contact_is_email(string $alternativeContact, string $number): void
    {
        $contact = new Contact([
            'email' => 'test@nodifi.test',
            'preferredContact' => 'email',
            $alternativeContact => [
                'number' => $number,
            ],
        ]);

        $this->assertSame($number, $contact->number());
    }

    /** @test */
    public function it_handles_no_contact_details_present(): void
    {
        $contact = new Contact([
            'email' => 'test@nodifi.test',
            'preferredContact' => 'email',
        ]);

        $this->assertNull($contact->number());
    }

    public static function preferredContactProvider(): iterable
    {
        yield 'Mobile' => ['mobile', '0498765432'];
        yield 'Work' => ['workPhone', '0881234567'];
        yield 'Home' => ['homePhone', '0887654321'];
    }
}
