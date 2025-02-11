<?php

namespace Tests\Feature\LenderIntegrations\Traits;

use App\Lenders\CommonHelper;
use App\Models\Application\Person;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('Services')]
class CommonHelperTest extends TenantedTestCase
{
    use CommonHelper;

    public static function titleProvider(): iterable
    {
        yield 'Single Male' => ['Mr', 'Male', 'Single'];

        yield 'Married Male' => ['Mr', 'Male', 'Single'];

        yield 'Single Female' => ['Ms', 'Female', 'Single'];

        yield 'Married Female' => ['Mrs', 'Female', 'Married'];

        yield 'No gender' => ['Mr', null, null];

        yield 'No marital status' => ['Ms', 'Female', null];
    }

    public static function countryProvider(): iterable
    {
        yield 'Australia' => ['AUS', 'Australia'];

        yield 'Philippines' => ['PHL', 'Philippines'];

        yield 'Saudi Arabia' => ['SAU', 'Saudi Arabia'];

        yield 'Null' => ['AUS', null];
    }

    #[DataProvider('countryProvider')]
    #[Test]
    public function it_can_get_country_code_alpha3_correctly(?string $expected, ?string $country): void
    {
        $this->assertSame($expected, $this->getCountryCode($country));
    }

    #[Test]
    public function it_handles_no_value_passed_to_get_country_code(): void
    {
        $this->assertSame('AUS', $this->getCountryCode());
    }

    #[DataProvider('titleProvider')]
    #[Test]
    public function it_can_get_person_title_correctly(string $expected, ?string $gender, ?string $maritalStatus): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = Person::factory()->make([
            'gender' => $gender,
            'marital_status' => $maritalStatus,
        ]);
        $this->assertSame($expected, $person->title);
    }
}
