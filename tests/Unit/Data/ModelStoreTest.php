<?php

namespace Tests\Unit\Data;

use App\Models\Application\Asset;
use App\Nodifi\ModelStore;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ModelStoreTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        ModelStore::purge();
    }

    #[Test]
    public function it_can_key_a_model(): void
    {
        $this->assertSame(
            'App\Models\Application\Asset:34567',
            ModelStore::keyForModel(Asset::make()->forceFill(['id' => 34567]))
        );
    }

    #[Test]
    public function it_remembers_a_model(): void
    {
        $ulid = ModelStore::remember($model = Asset::make()->forceFill([
            'id' => 12345,
        ]));
        $key = ModelStore::keyForModel($model);
        $map = ModelStore::map();

        $this->assertArrayHasKey($key, $map);
        $this->assertSame($ulid, $map[$key]);
        $this->assertSame($ulid, ModelStore::get($model));
    }

    #[Test]
    public function it_does_not_duplicate_an_existing_mapped_value(): void
    {
        $ulid = ModelStore::remember($model = Asset::make()->forceFill([
            'id' => 12345,
        ]));

        $this->assertCount(1, ModelStore::map());
        $this->assertSame($ulid, ModelStore::remember($model));
        $this->assertCount(1, ModelStore::map());
    }

    #[Test]
    public function it_can_forget_a_mapped_value(): void
    {
        $ulid = ModelStore::remember($model = Asset::make()->forceFill([
            'id' => 23456,
        ]));

        $this->assertSame($ulid, ModelStore::remember($model));

        ModelStore::forget($model);

        $this->assertArrayNotHasKey('App\Models\Application\Asset:23456', ModelStore::map());
        $this->assertNull(ModelStore::get($model));
    }

    #[Test]
    public function it_can_flush_a_model_store(): void
    {
        $ulid = ModelStore::remember($model = Asset::make()->forceFill([
            'id' => 45678,
        ]));

        $this->assertSame($ulid, ModelStore::get($model));
        $this->assertCount(1, ModelStore::map());

        ModelStore::purge();

        $this->assertNull(ModelStore::get($model));
        $this->assertCount(0, ModelStore::map());
    }
}
