<?php

namespace Tests\Unit\Enum;

use App\Nodifi\Enum\Kinds\Asset;
use App\Nodifi\Enum\Kinds\Expense;
use App\Nodifi\Enum\Kinds\Liability;
use Tests\TestCase;

class KindsTest extends TestCase
{
    public static function kindsWithAmpersandProvider(): iterable
    {
        yield 'Card & Credit Payment' => [fn () => Expense::cardCreditPayment(), 'Card & Credit Payment'];

        yield 'Cards & Credit' => [fn () => Liability::cardsCredit(), 'Cards & Credit'];

        yield 'Stock & Equipment' => [fn () => Asset::stockEquipment(), 'Stock & Equipment'];
    }

    /**
     * @test
     *
     * @dataProvider kindsWithAmpersandProvider
     */
    public function it_handles_enum_with_ampersand(callable $kind, string $expected)
    {
        $this->assertSame($expected, $kind()->label);
    }
}
