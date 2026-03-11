<?php

namespace Tests;

use App\MyCRM\MyCrm;
use App\Nodifi\Facades\NodifiData;
use Faker\Generator;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\WithCachedConfig;
use Illuminate\Foundation\Testing\WithCachedRoutes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\ParallelTesting;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Assert as PHPUnit;
use Saloon\Http\Faking\MockClient;
use Swaggest\JsonSchema\InvalidValue;
use Swaggest\JsonSchema\Schema;
use Tests\Concerns\CreatesApplication;
use Tests\Concerns\PreventSaloonRequests;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use PreventSaloonRequests;
    use WithCachedConfig;
    use WithCachedRoutes;

    protected function setUp(): void
    {
        parent::setUp();

        // Resets unique values in factories between each test.
        app(Generator::class)->unique(reset: true);

        TestResponse::macro('assertJsonSchema', function (string $schema) {
            $basePath = config('json-schema-assertions.schema_base_path', '');

            if ($basePath !== '' && ! file_exists($schema)) {
                $schema = rtrim($basePath, '/').'/'.$schema.'.json';
            }

            try {
                Schema::import(json_decode(file_get_contents($schema)))->in(json_decode($this->content()));
            } catch (InvalidValue $e) {
                PHPUnit::fail($e->getMessage());
            }

            PHPUnit::assertTrue(true);

            return $this;
        });
    }

    public function assertSignedRoute(string $actual, ?string $name = null, array $parameters = []): self
    {
        $request = Request::create($actual);

        $this->assertTrue($request->hasValidSignature(), 'The URL is not a valid signed route.');

        $this->assertSame(
            app('url')->to(route($name, $parameters)),
            $request->fullUrlWithoutQuery([
                'signature',
                'expires',
            ])
        );

        return $this;
    }

    public function simulateProduction(): void
    {
        NodifiData::shouldReceive('isInProduction')->andReturn(true);
    }

    public function isParallelTesting(): bool
    {
        return ParallelTesting::token() !== false;
    }

    /**
     * @param  array<array-key, mixed>  $mock
     */
    protected function mycrmClient(array $mock = [], ?int $userId = null): MyCrm
    {
        $client = app(MyCrm::class)->withMockClient(new MockClient($mock));

        if (! is_null($userId)) {
            $client->onBehalfOfUser($userId);
        }

        return $client;
    }

    protected function withoutEvents(): self
    {
        Event::fake();

        return $this;
    }
}
