<?php

namespace Tests\Unit\Enum;

use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class IncomeTest extends TestCase
{
    public static function constructsFromEmploymentJobStatusProvider(): iterable
    {
        yield [
            fn () => Income::PAYGEmployment(),
            fn () => EmploymentJobStatus::fullTime(),
        ];

        yield [
            fn () => Income::PAYGEmployment(),
            fn () => EmploymentJobStatus::partTime(),
        ];

        yield [
            fn () => Income::PAYGEmployment(),
            fn () => EmploymentJobStatus::casual(),
        ];

        yield [
            fn () => Income::PAYGEmployment(),
            fn () => EmploymentJobStatus::contract(),
        ];

        yield [
            fn () => Income::selfEmployed(),
            fn () => EmploymentJobStatus::selfEmployedSoleTrader(),
        ];

        yield [
            fn () => Income::selfEmployed(),
            fn () => EmploymentJobStatus::selfEmployedCompany(),
        ];

        yield [
            fn () => Income::selfEmployed(),
            fn () => EmploymentJobStatus::selfEmployedOther(),
        ];

        yield [
            fn () => Income::noIncome(),
            fn () => EmploymentJobStatus::notGainFullyEmployed(),
        ];

        yield [
            fn () => Income::otherIncome(),
            fn () => EmploymentJobStatus::otherIncome(),
        ];

        yield 'Null' => [
            fn () => Income::otherIncome(),
            fn () => null,
        ];
    }

    public static function propertyIncomeProvider(): iterable
    {
        yield 'Rental' => [fn () => Income::rentalIncome(), true];

        yield 'Investment' => [fn () => Income::investmentIncome(), true];

        yield 'PAYG' => [fn () => Income::PAYGEmployment(), false];

        yield 'Centrelink' => [fn () => Income::centrelink(), false];
    }

    #[DataProvider('propertyIncomeProvider')]
    #[Test]
    public function it_identifies_property_income(callable $kind, bool $expected): void
    {
        $this->assertSame($expected, $kind()->isProperty());
    }

    #[DataProvider('constructsFromEmploymentJobStatusProvider')]
    #[Test]
    public function it_constructs_from_employment_job_status($expected, $employmentJobStatus): void
    {
        $this->assertEquals($expected(), Income::fromEmploymentJobStatus($employmentJobStatus()));
    }
}
