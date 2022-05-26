<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\TenantedTestCase;

class LixiTransactionServiceTest extends TenantedTestCase
{
    use AuthenticatesApiUsers;

    /** @test */
    public function it_can_ingest_a_lixi_package()
    {
        Event::fake(TriggeredService::class);

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
            return $event->eventName === 'run.lixiTransaction';
        });
    }

    /** @test */
    public function it_requires_the_lixi_package()
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('lixi')
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);

        Storage::assertExists($key = "lixi-request-{$response->headers->get('X-Request-ID')}");

        // This ensures we are only ever storing the *encrypted* Lixi package
        $this->assertStringNotContainsString('"lixi"', Storage::get($key));
    }

    /**
     * @test
     * @dataProvider invalidPackageProvider
     */
    public function it_requires_a_valid_lixi_package(array $package)
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $package,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('lixi')
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);

        Storage::assertExists($key = "lixi-request-{$response->headers->get('X-Request-ID')}");

        // This ensures we are only ever storing the *encrypted* Lixi package
        $this->assertStringNotContainsString('"lixi"', Storage::get($key));
    }

    public function invalidPackageProvider(): iterable
    {
        yield ['Empty' => [[]]];
        yield ['No content' => ['Package' => []]];
        yield ['No application' => ['Package' => ['Content' => []]]];
    }
}
