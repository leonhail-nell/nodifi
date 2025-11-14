<?php

declare(strict_types=1);

namespace Tests\Unit\TypeScriptTransformer;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use App\TypeScriptTransformer\EnumWriter;
use App\TypeScriptTransformer\TypeWriter;
use PHPUnit\Framework\Attributes\Test;
use ReflectionClass;
use Spatie\Enum\Enum;
use Spatie\LaravelData\Data;
use Spatie\Snapshots\MatchesSnapshots;
use Spatie\TypeScriptTransformer\Actions\ReplaceSymbolsInCollectionAction;
use Spatie\TypeScriptTransformer\Structures\TypesCollection;
use Spatie\TypeScriptTransformer\Transformers\DtoTransformer;
use Tests\TestCase;

class WriterTest extends TestCase
{
    use MatchesSnapshots;

    #[Test]
    public function it_transforms_types_seperated_from_enums_correctly(): void
    {
        $collection = TypesCollection::create();
        $collection[TestData::class] = $this->app->make(DtoTransformer::class)->transform(new ReflectionClass(TestData::class), 'TestData');
        $collection[TestSpatieEnum::class] = $this->app->make(AsConstEnumTransformer::class)->transform(new ReflectionClass(TestSpatieEnum::class), 'TestSpatieData');
        $collection[TestBackedEnum::class] = $this->app->make(AsConstEnumTransformer::class)->transform(new ReflectionClass(TestBackedEnum::class), 'TestBackedData');

        (new ReplaceSymbolsInCollectionAction())->execute(
            $collection,
            (new TypeWriter())->replacesSymbolsWithFullyQualifiedIdentifiers()
        );

        $this->assertMatchesTextSnapshot((new TypeWriter())->format($collection));
        $this->assertMatchesTextSnapshot((new EnumWriter())->format($collection));
    }

    #[Test]
    public function it_handles_non_backed_enums(): void
    {
        $shouldFailGracefullyAndReturnNull = $this->app->make(AsConstEnumTransformer::class)->transform(new ReflectionClass(TestEnum::class), 'TestEnum');

        $this->assertNull($shouldFailGracefullyAndReturnNull);
    }
}

class TestData extends Data
{
    public function __construct(
        public string $foo,
        public int $bar,
        public TestSpatieEnum $testSpatieEnum,
        public TestBackedEnum $testBackedEnum,
    ) {}
}

/**
 * @method static self foo()
 * @method static self bar()
 */
class TestSpatieEnum extends Enum {}

enum TestEnum
{
    case Foo;

    case Bar;
}

enum TestBackedEnum: string
{
    case Foo = "Foo's is a Str";

    case Bar = 'Bar IS A Str';

    case Baz = '123';
}
