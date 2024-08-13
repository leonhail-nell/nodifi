<?php

namespace Tests\Unit\Enum\Lender;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Frequency;
use Spatie\Enum\Enum as BaseEnum;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\TestCase;
use Tests\Unit\Enum\Lender\BackedFrequency as TestBackedFrequency;
use Tests\Unit\Enum\Lender\BasicFrequency as TestBasicFrequency;

class MappingTest extends TestCase
{
    public static function fromNativeEnumProvider(): iterable
    {
        yield 'Basic - Weekly' => [TestBasicFrequency::Weekly, fn () => Mappable::firstValue()];

        yield 'Basic - Fortnightly' => [TestBasicFrequency::Fortnightly, fn () => Mappable::secondValue()];

        yield 'Basic - Monthly' => [TestBasicFrequency::Monthly, fn () => Mappable::thirdValue()];

        yield 'Backed - Weekly' => [TestBackedFrequency::Weekly, fn () => Mappable::firstValue()];

        yield 'Backed - Fortnightly' => [TestBackedFrequency::Fortnightly, fn () => Mappable::secondValue()];

        yield 'Backed - Monthly' => [TestBackedFrequency::Monthly, fn () => Mappable::thirdValue()];
    }

    public static function toNativeEnumProvider(): iterable
    {
        yield 'Basic - Weekly' => [fn () => BasicMappable::firstValue(), TestBasicFrequency::Weekly];

        yield 'Basic - Fortnightly' => [fn () => BasicMappable::secondValue(), TestBasicFrequency::Fortnightly];

        yield 'Basic - Monthly' => [fn () => BasicMappable::thirdValue(), TestBasicFrequency::Monthly];

        yield 'Backed - Weekly' => [fn () => BackedMappable::firstValue(), TestBackedFrequency::Weekly];

        yield 'Backed - Fortnightly' => [fn () => BackedMappable::firstValue(), TestBackedFrequency::Weekly];

        yield 'Backed - Monthly' => [fn () => BackedMappable::firstValue(), TestBackedFrequency::Weekly];
    }

    public static function reverseLenderMappingProvider(): iterable
    {
        yield 'First value - weekly' => ['firstValue', 'Weekly'];

        yield 'Second value - fortnightly' => ['secondValue', 'fortnightly'];

        yield 'Third value - monthly' => ['thirdValue', 'Monthly'];
    }

    public static function lenderMappingProvider(): iterable
    {
        yield 'first-value - weekly' => ['first-value', 'Weekly'];

        yield 'second-value - fortnightly' => ['second-value', 'Fortnightly'];

        yield 'third-value - monthly' => ['third-value', 'Monthly'];
    }

    /** @test */
    public function it_maps_a_string_to_the_correct_lender_value(): void
    {
        EnumAssertions::assertSameEnum(
            Mappable::firstValue(),
            Mappable::fromNodifi('Weekly')
        );
    }

    /** @test */
    public function it_maps_an_enum_to_the_correct_lender_value(): void
    {
        EnumAssertions::assertSameEnum(
            Mappable::secondValue(),
            Mappable::fromNodifi(Frequency::fortnightly())
        );
    }

    /** @test */
    public function it_maps_a_blank_value_to_the_lender_default(): void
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
    public function it_maps_a_lender_value_to_the_correct_nodifi_value(string $lender, string $nodifi): void
    {
        EnumAssertions::assertSameEnum(
            Frequency::from($nodifi),
            Mappable::from($lender)->toNodifi()
        );
    }

    /**
     * @test
     *
     * @dataProvider lenderMappingProvider
     */
    public function it_maps_an_enum_to_the_correct_lender_value_with_kebab_case(string $expected, string $nodifi): void
    {
        $this->assertSame($expected, Mappable::fromNodifi(Frequency::{$nodifi}())->value);
    }

    /**
     * @test
     *
     * @dataProvider fromNativeEnumProvider
     */
    public function it_maps_a_native_enumeration(
        TestBasicFrequency|TestBackedFrequency $nodifi,
        callable $lender,
    ) {
        EnumAssertions::assertSameEnum(
            $lender(),
            Mappable::fromNodifi($nodifi)
        );
    }

    /**
     * @test
     *
     * @dataProvider toNativeEnumProvider
     */
    public function it_maps_from_a_native_enumeration(
        callable $lender,
        TestBasicFrequency|TestBackedFrequency $nodifi,
    ) {
        $this->assertSame($nodifi, $lender()->toNodifi());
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

    protected static function values(): array
    {
        return [
            'firstValue' => 'first-value',
            'secondValue' => 'second-value',
            'thirdValue' => 'third-value',
        ];
    }

    public function nodifiEnum(): string
    {
        return Frequency::class;
    }
}

/**
 * @method static self firstValue()
 * @method static self secondValue()
 * @method static self thirdValue()
 */
class BasicMappable extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            TestBasicFrequency::Weekly->name => static::firstValue()->value,
            TestBasicFrequency::Fortnightly->name => static::secondValue()->value,
            TestBasicFrequency::Monthly->name => static::thirdValue()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return TestBasicFrequency::class;
    }
}

/**
 * @method static self firstValue()
 * @method static self secondValue()
 * @method static self thirdValue()
 */
class BackedMappable extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            TestBackedFrequency::Weekly->name => static::firstValue()->value,
            TestBackedFrequency::Fortnightly->name => static::secondValue()->value,
            TestBackedFrequency::Monthly->name => static::thirdValue()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return TestBackedFrequency::class;
    }
}
