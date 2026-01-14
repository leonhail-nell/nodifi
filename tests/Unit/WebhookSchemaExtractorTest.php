<?php

declare(strict_types=1);

use App\Data\Data;
use App\Enums\ReferralType;
use App\Webhooks\Services\WebhookSchemaExtractor;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;

beforeEach(function () {
    $this->extractor = app()->make(WebhookSchemaExtractor::class);
});

test('extracts basic schema from simple data class', function () {
    $schema = $this->extractor->extractSchema(SimpleTestData::class);

    expect($schema)->toBe([
        'type' => 'object',
        'properties' => [
            'id' => ['type' => 'integer'],
            'name' => ['type' => 'string'],
            'active' => ['type' => 'boolean'],
        ],
        'required' => ['id', 'name', 'active'],
    ]);
});

test('extracts schema with nullable properties', function () {
    $schema = $this->extractor->extractSchema(NullableTestData::class);

    expect($schema)->toBe([
        'type' => 'object',
        'properties' => [
            'id' => ['type' => 'integer'],
            'description' => ['type' => 'string', 'nullable' => true],
        ],
        'required' => ['id'],
    ]);
});

test('extracts schema with transformed datetime', function () {
    $schema = $this->extractor->extractSchema(DateTimeTestData::class);

    expect($schema['properties'])->toHaveKey('createdAt');
    expect($schema['properties']['createdAt']['type'])->toBe('string');
    expect($schema['properties']['createdAt']['format'])->toBe('date-time');
});

test('extracts schema with snake case mapping', function () {
    $schema = $this->extractor->extractSchema(SnakeCaseTestData::class);

    expect($schema['properties'])->toHaveKey('user_id');
    expect($schema['properties'])->toHaveKey('created_at');
    expect($schema['properties'])->not->toHaveKey('userId');
    expect($schema['properties'])->not->toHaveKey('createdAt');
});

test('extracts schema with enum property', function () {
    $schema = $this->extractor->extractSchema(EnumTestData::class);

    expect($schema['properties'])->toHaveKey('type');
    expect($schema['properties']['type']['type'])->toBe('string');
    expect($schema['properties']['type'])->toHaveKey('enum');
    //        $this->assertContains('Co-Pilot', $schema['properties']['type']['enum']);
    //        $this->assertContains('Hybrid', $schema['properties']['type']['enum']);
    //        $this->assertContains('Tick n Flick', $schema['properties']['type']['enum']);
});

test('extracts all referenced schemas', function () {
    $schemas = $this->extractor->extractAllReferencedSchemas(NestedTestData::class);

    expect($schemas)->toHaveKey('NestedTestData');
    //        $this->assertArrayHasKey('SimpleTestData', $schemas);

    // Check that the nested reference is properly set
    $nestedSchema = $schemas['NestedTestData'];
    expect($nestedSchema['properties']['nested'])->toBe([
        '$ref' => '#/components/schemas/SimpleTestData',
    ]);
});

test('handles collection properties', function () {
    $schema = $this->extractor->extractSchema(CollectionTestData::class);

    expect($schema['properties'])->toHaveKey('tags');
    expect($schema['properties']['tags']['type'])->toBe('array');
    expect($schema['properties']['tags'])->toHaveKey('items');
});

test('handles map output name snake case mapping', function () {
    $schema = $this->extractor->extractSchema(MapOutputNameTestData::class);

    expect($schema)->toBe([
        'type' => 'object',
        'properties' => [
            'user_id' => ['type' => 'integer'],
            'created_at' => ['type' => 'string', 'format' => 'date-time'],
        ],
        'required' => ['user_id', 'created_at'],
    ]);
});

// Test Data Classes

class SimpleTestData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public bool $active,
    ) {}
}

class NullableTestData extends Data
{
    public function __construct(
        public int $id,
        public ?string $description = null,
    ) {}
}

#[MapName(SnakeCaseMapper::class)]
class SnakeCaseTestData extends Data
{
    public function __construct(
        public int $userId,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public Carbon $createdAt,
    ) {}
}

class DateTimeTestData extends Data
{
    public function __construct(
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public Carbon $createdAt,
    ) {}
}

class EnumTestData extends Data
{
    public function __construct(
        public ReferralType $type,
    ) {}
}

class NestedTestData extends Data
{
    public function __construct(
        public int $id,
        public SimpleTestData $nested,
    ) {}
}

class CollectionTestData extends Data
{
    public function __construct(
        public Collection $tags,
    ) {}
}

#[MapOutputName(SnakeCaseMapper::class)]
class MapOutputNameTestData extends Data
{
    public function __construct(
        public int $userId,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public Carbon $createdAt,
    ) {}
}
