<?php

namespace Tests\Feature\LenderIntegrations\Traits;

use App\Nodifi\Lenders\Traits\CommonHelper;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Services
 */
class CommonHelperTest extends TenantedTestCase
{
    use CommonHelper;

    /**
     * @test
     *
     * @dataProvider countryProvider
     */
    public function it_can_get_country_code_alpha3_correctly(?string $expected, ?string $country)
    {
        $this->assertSame($expected, $this->getCountryCode($country));
    }

    /** @test */
    public function it_handles_no_value_passed_to_get_country_code()
    {
        $this->assertSame('AUS', $this->getCountryCode());
    }

    /**
     * @test
     *
     * @dataProvider titleProvider
     */
    public function it_can_get_person_title_correctly(string $expected, ?string $gender, ?string $maritalStatus)
    {
        /** @var \App\Models\Application\Person $person */
        $person = FactoryHelpers::factory('people')->make([
            'gender' => $gender,
            'marital_status' => $maritalStatus,
        ]);
        $this->assertSame($expected, $this->getPersonTitle($person));
    }

    public function titleProvider(): iterable
    {
        yield 'Single Male' => ['Mr', 'Male', 'Single'];
        yield 'Married Male' => ['Mr', 'Male', 'Single'];
        yield 'Single Female' => ['Ms', 'Female', 'Single'];
        yield 'Married Female' => ['Mrs', 'Female', 'Married'];
        yield 'No gender' => ['Mr', null, null];
        yield 'No marital status' => ['Ms', 'Female', null];
    }

    public function countryProvider(): iterable
    {
        yield 'Australia' => ['AUS', 'Australia'];
        yield 'Philippines' => ['PHL', 'Philippines'];
        yield 'Saudi Arabia' => ['SAU', 'Saudi Arabia'];
        yield 'Null' => ['AUS', null];
    }
}
