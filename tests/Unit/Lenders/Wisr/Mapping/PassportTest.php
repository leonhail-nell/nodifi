<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\Passport;
use Tests\TestCase;

class PassportTest extends TestCase
{
    /** @test */
    public function it_correctly_maps_passport_country(): void
    {
        $passport = new Passport([
            'country' => 'Australia',
            'number' => 'AB123456',
        ]);

        $this->assertSame('australia', $passport->toArray()['country']);
    }

    /** @test */
    public function it_correctly_maps_multi_word_passport_country(): void
    {
        $passport = new Passport([
            'country' => 'New Zealand',
            'number' => 'KI123456',
        ]);

        $this->assertSame('new-zealand', $passport->toArray()['country']);
    }
}
