<?php

namespace Tests\Unit\Values;

use App\Values\Acn;
use InvalidArgumentException;
use Tests\TestCase;

class AcnTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider validAcnProvider
     */
    public function it_handles_valid_abn(string $value)
    {
        $acn = Acn::make($value);

        $this->assertSame('619419028', $acn->value);
        $this->assertSame('619 419 028', $acn->formatted);
        $this->assertSame('619419028', (string) $acn);
        $this->assertSame('619419028', $acn->toString());
        $this->assertSame('619 419 028', $acn->toString(formatted: true));
        $this->assertSame('619419028', $acn->__toString());
    }

    /**
     * @test
     *
     * @dataProvider invalidAcnProvider
     */
    public function it_handles_invalid_abn(?string $value)
    {
        $this->expectException(InvalidArgumentException::class);

        new Acn($value);
    }

    public static function validAcnProvider(): array
    {
        return [
            'No spaces' => ['619419028'],
            'Spaces' => ['619 419 028'],
            'Spaces before' => ['  619419028'],
            'Spaces after' => ['619419028  '],
            'Additional characters' => ['cd619 efg 419 028&^$ '],
        ];
    }

    public static function invalidAcnProvider(): array
    {
        return [
            'Empty' => [''],
            'Null' => [null],
            'Invalid value' => ['619419029'],
            'Too short' => ['61941902'],
            'Too long' => ['6194190289'],
        ];
    }
}
