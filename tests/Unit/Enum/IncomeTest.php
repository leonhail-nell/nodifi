<?php

namespace Tests\Unit\Enum;

use App\Nodifi\Enum\Kinds\Income;
use Tests\TestCase;

class IncomeTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider propertyIncomeProvider
     */
    public function it_identifies_property_income(callable $kind, bool $expected): void
    {
        $this->assertSame($expected, $kind()->isProperty());
    }

    public function propertyIncomeProvider(): iterable
    {
        yield 'Rental' => [fn () => Income::rentalIncome(), true];
        yield 'Investment' => [fn () => Income::investmentIncome(), true];
        yield 'PAYG' => [fn () => Income::PAYGEmployment(), false];
        yield 'Centrelink' => [fn () => Income::centrelink(), false];
    }
}
