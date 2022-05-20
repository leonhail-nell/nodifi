<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use Illuminate\Support\Facades\Event;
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
            ->withoutExceptionHandling()
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi-package-mycrm-2521439'),
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->assertOk();

        Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
            return $event->eventName === 'run.lixiTransaction';
        });
    }

    /** @test */
    public function it_requires_the_lixi_package()
    {
        Event::fake(TriggeredService::class);

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [], $this->authenticateAs($this->resolveActor('admin')))
            ->assertJsonValidationErrors('lixi')
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
    }

    /**
     * @test
     * @dataProvider invalidPackageProvider
     */
    public function it_requires_a_valid_lixi_package(array $package)
    {
        Event::fake(TriggeredService::class);

        $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $package,
            ], $this->authenticateAs($this->resolveActor('admin')))
            ->tap(fn ($r) => ray($r->json()))
            ->assertJsonValidationErrors('lixi')
            ->assertStatus(422);

        Event::assertNotDispatched(TriggeredService::class);
    }

    public function invalidPackageProvider(): iterable
    {
        yield ['Empty' => [[]]];
        yield ['No content' => ['Package' => []]];
        yield ['No application' => ['Package' => ['Content' => []]]];
    }
}
