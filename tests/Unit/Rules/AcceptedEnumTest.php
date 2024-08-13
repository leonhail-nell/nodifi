<?php

namespace Tests\Unit\Rules;

use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Gender;
use App\Rules\AcceptedEnum;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use Tests\TenantedTestCase;

class AcceptedEnumTest extends TenantedTestCase
{
    public static function validatorRuleProvider(): array
    {
        return [
            'class' => [Country::class],
            'config' => ['config:values.countries'],
        ];
    }

    public static function blankRuleProvider(): array
    {
        return [
            'Empty' => [''],
            'Empty-ish' => [' '],
            'Null' => [null],
        ];
    }

    public static function otherEnumValuesProvider(): array
    {
        return [
            'Gender values - invalid' => ['config:values.genders', 'Unacceptable', false],
            'Gender enum - invalid' => [Gender::class, 'Something else', false],
            'Gender values - valid' => ['config:values.genders', 'Male', true],
            'Gender enum - valid' => [Gender::class, 'Other', true],
        ];
    }

    /**
     * @test
     *
     * @dataProvider validatorRuleProvider
     */
    public function it_has_valid_field_within_country_list(string $rule): void
    {
        $this->assertTrue(
            Validator::make(
                ['primary_country_of_citizenship' => 'New Zealand'],
                ['primary_country_of_citizenship' => new AcceptedEnum($rule)],
            )->passes()
        );
    }

    /** @test */
    public function it_works_with_valid_country_with_comma(): void
    {
        $this->assertTrue(
            Validator::make(
                ['primary_country_of_citizenship' => 'Korea, South'],
                ['primary_country_of_citizenship' => new AcceptedEnum(Country::class)],
            )->passes()
        );
    }

    /**
     * @test
     *
     * @dataProvider validatorRuleProvider
     */
    public function it_has_invalid_field_within_country_list(string $rule): void
    {
        $this->assertFalse(
            Validator::make(
                ['primary_country_of_citizenship' => 'An invalid country with ,,, comma'],
                ['primary_country_of_citizenship' => new AcceptedEnum($rule)],
            )->passes()
        );
    }

    /** @test */
    public function it_throws_exception_with_enum_class_that_does_not_exist(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Validator::make(
            ['primary_country_of_citizenship' => 'An invalid country with ,,, comma'],
            ['primary_country_of_citizenship' => new AcceptedEnum(SomeClass::class)], // @phpstan-ignore-line
        )->passes();
    }

    /** @test */
    public function it_throws_exception_with_invalid_enum_class(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Validator::make(
            ['primary_country_of_citizenship' => 'Australia'],
            ['primary_country_of_citizenship' => new AcceptedEnum(NotAnEnum::class)],
        )->passes();
    }

    /**
     * @test
     *
     * @dataProvider blankRuleProvider
     */
    public function it_handles_nothing_passed_as_rule(?string $rule): void
    {
        $this->expectException(InvalidArgumentException::class);

        Validator::make(
            ['primary_country_of_citizenship' => 'Australia'],
            ['primary_country_of_citizenship' => new AcceptedEnum($rule)],
        )->passes();
    }

    /** @test */
    public function it_handles_typo_in_config_definition(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Validator::make(
            ['primary_country_of_citizenship' => 'Australia'],
            ['primary_country_of_citizenship' => new AcceptedEnum('config:values.contries')],
        )->passes();
    }

    /**
     * @test
     *
     * @dataProvider otherEnumValuesProvider
     */
    public function it_works_with_other_enum_config_values(string $rule, string $value, bool $expected): void
    {
        $this->assertSame(
            $expected,
            Validator::make(
                ['gender' => $value],
                ['gender' => new AcceptedEnum($rule)],
            )->passes()
        );
    }
}

class NotAnEnum
{
    //
}
