<?php

namespace Tests\Unit\Values;

use App\Values\Abn;
use InvalidArgumentException;
use Tests\TestCase;

class AbnTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider validAbnProvider
     */
    public function it_handles_valid_abn(string $value)
    {
        $abn = Abn::make($value);

        $this->assertSame('19619419028', $abn->value);
        $this->assertSame('19 619 419 028', $abn->formatted);
        $this->assertSame('19619419028', (string) $abn);
        $this->assertSame('19619419028', $abn->toString());
        $this->assertSame('19 619 419 028', $abn->toString(formatted: true));
        $this->assertSame('19619419028', $abn->__toString());
    }

    /**
     * @test
     *
     * @dataProvider invalidAbnProvider
     */
    public function it_handles_invalid_abn(?string $value)
    {
        $this->expectException(InvalidArgumentException::class);

        new Abn($value);
    }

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
            'Invalid value' => ['20619419028'],
            'Too short' => ['1961941902'],
            'Too long' => ['196194190289'],
        ];
    }
}
