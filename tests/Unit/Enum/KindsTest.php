<?php

namespace Tests\Unit\Enum;

use App\Nodifi\Enum\Kinds\Asset;
use App\Nodifi\Enum\Kinds\Expense;
use App\Nodifi\Enum\Kinds\Liability;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class KindsTest extends TestCase
{
    public static function kindsWithAmpersandProvider(): iterable
    {
        yield 'Card & Credit Payment' => [fn () => Expense::cardCreditPayment(), 'Card & Credit Payment'];

        yield 'Cards & Credit' => [fn () => Liability::cardsCredit(), 'Cards & Credit'];

        yield 'Stock & Equipment' => [fn () => Asset::stockEquipment(), 'Stock & Equipment'];
    }

    #[DataProvider('kindsWithAmpersandProvider')]
    #[Test]
    public function it_handles_enum_with_ampersand(callable $kind, string $expected): void
    {
        $this->assertSame($expected, $kind()->label);
    }
}
