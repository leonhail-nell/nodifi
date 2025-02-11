<?php

namespace Tests\Unit\Values;

use App\Values\Abn;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AbnTest extends TestCase
{
    public static function validAbnProvider(): array
    {
        return [
            'No spaces' => ['19619419028'],
            'Spaces' => ['19 619 419 028'],
            'Spaces before' => ['  19619419028'],
            'Spaces after' => ['19619419028  '],
            'Additional characters' => ['ab19 cd619 efg 419 028&^$ '],
        ];
    }

    public static function invalidAbnProvider(): array
    {
        return [
            'Empty' => [''],
            'Null' => [null],
            'Too short' => ['1961941902'],
            'Too long' => ['196194190289'],
        ];
    }

    #[DataProvider('validAbnProvider')]
    #[Test]
    public function it_handles_valid_abn(string $value): void
    {
        $abn = Abn::make($value);

        $this->assertSame('19619419028', $abn->value);
        $this->assertSame('19 619 419 028', $abn->formatted);
        $this->assertSame('19619419028', (string) $abn);
        $this->assertSame('19619419028', $abn->toString());
        $this->assertSame('19 619 419 028', $abn->toString(formatted: true));
        $this->assertSame('19619419028', $abn->__toString());
    }

    #[DataProvider('invalidAbnProvider')]
    #[Test]
    public function it_handles_invalid_abn(?string $value): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Abn($value);
    }
}
