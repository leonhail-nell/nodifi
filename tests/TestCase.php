<?php

namespace Tests;

use App\MyCRM\MyCrm;
use App\Nodifi\Facades\NodifiData;
use App\User;
use Faker\Generator;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\ParallelTesting;
use Saloon\Http\Faking\MockClient;
use Saloon\MockConfig;
use Tests\Concerns\CreatesApplication;
use Tests\Concerns\PreventSaloonRequests;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use PreventSaloonRequests;

    protected function setUp(): void
    {
        parent::setUp();

        // Resets unique values in factories between each test.
        app(Generator::class)->unique(reset: true);

        MockConfig::setFixturePath('tests/fixtures/saloon');
    }

    public function centralUser(): User
    {
        return tap(User::factory()->make(), function (User $user): void {
            $user->setConnection('central');
            $user->makeVisible('password');

            // Central user does not use updated_at; disable timestamps and set created_at manually
            $user->timestamps = false;
            $user->created_at = now();

            // Central user does not have email_verified_at
            unset($user->email_verified_at);

            $user->save();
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
