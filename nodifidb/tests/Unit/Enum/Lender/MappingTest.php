<?php

namespace Tests\Unit\Enum\Lender;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Frequency;
use Spatie\Enum\Enum as BaseEnum;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TestCase;

class MappingTest extends TestCase
{
    /** @test */
    public function it_maps_a_string_to_the_correct_lender_value()
    {
        EnumAssertions::assertSameEnum(
            Mappable::firstValue(),
            Mappable::fromNodifi('Weekly')
        );
    }

    /** @test */
    public function it_maps_an_enum_to_the_correct_lender_value()
    {
        EnumAssertions::assertSameEnum(
            Mappable::secondValue(),
            Mappable::fromNodifi(Frequency::fortnightly())
        );
    }

    /** @test */
    public function it_maps_a_blank_value_to_the_lender_default()
    {
        EnumAssertions::assertSameEnum(
            Mappable::thirdValue(),
            Mappable::fromNodifi('')
        );

        EnumAssertions::assertSameEnum(
            Mappable::thirdValue(),
            Mappable::fromNodifi(null)
        );
    }

    /**
     * @test
     *
     * @dataProvider reverseLenderMappingProvider
     */
    public function it_maps_a_lender_value_to_the_correct_nodifi_value(string $lender, string $nodifi)
    {
        EnumAssertions::assertSameEnum(
            Frequency::from($nodifi),
            Mappable::from($lender)->toNodifi()
        );
    }

    public function reverseLenderMappingProvider(): iterable
    {
        yield 'First value - weekly' => ['firstValue', 'Weekly'];
        yield 'Second value - fortnightly' => ['secondValue', 'fortnightly'];
        yield 'Third value - monthly' => ['thirdValue', 'Monthly'];
    }
}

/**
 * @method static self firstValue()
 * @method static self secondValue()
 * @method static self thirdValue()
 */
class Mappable extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Frequency::weekly()->value => static::firstValue()->value,
            Frequency::fortnightly()->value => static::secondValue()->value,
            Frequency::monthly()->value => static::thirdValue()->value,
        ];
    }

    public static function lenderDefault(): ?BaseEnum
    {
        return static::thirdValue();
    }

    public function nodifiEnum(): string
    {
        return Frequency::class;
    }
}
