<?php

namespace Tests\Unit\Enum;

use App\Nodifi\Enum\Values\Country;
use Tests\TestCase;

class CountryTest extends TestCase
{
    /** @test */
    public function it_determines_australia_is_not_outside_australia(): void
    {
        $this->assertFalse(Country::outsideAustralia('Australia'));
    }

    /** @test */
    public function it_determines_other_countries_are_outside_australia(): void
    {
        $this->assertTrue(Country::outsideAustralia('New Zealand'));
        $this->assertTrue(Country::outsideAustralia('Philippines'));
    }

    /** @test */
    public function it_determines_typos_are_outside_australia(): void
    {
        $this->assertTrue(Country::outsideAustralia('New Zealaland'));
    }

    /** @test */
    public function it_accepts_country_enum_for_comparison(): void
    {
        $this->assertTrue(Country::outsideAustralia(Country::newZealand()));
        $this->assertFalse(Country::outsideAustralia(Country::australia()));
    }
}
