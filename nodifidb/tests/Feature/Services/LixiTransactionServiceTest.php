<?php

namespace Tests\Feature\Services;

use App\Events\Services\TriggeredService;
use App\Http\Helpers\JsonApi\Resources;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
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
            ->assertCreated();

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

    /** @test */
    public function it_creates_an_application_resource_for_a_valid_package()
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        $actor = tap($this->resolveActor('admin'), function (User $actor) {
            Passport::actingAs($actor = $this->resolveActor('admin'));

            $actor->load('groups');
        });

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439'),
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('owner', 'group', 'addresses', 'people', 'businesses', 'liabilities', 'assets', 'incomes')
            ->firstWhere('guid', $response->json('application.guid'));

        $this->assertNotNull($application);
        $this->assertTrue($application->owner->is($actor));
        $this->assertTrue($application->group->is($actor->groups->first()));

        $this->assertSame(5, $application->addresses->count());
        $this->assertSame(2, $application->people->count());
        $this->assertSame(1, $application->businesses->count());
        $this->assertSame(8, $application->liabilities->count());
        $this->assertSame(11, $application->assets->count());
        $this->assertSame(1, $application->incomes->count());

        // Don't store the pacakge on successful ingest
        Storage::assertMissing("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_handles_payg_income()
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521440'),
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('incomes')
            ->firstWhere('guid', $response->json('application.guid'));

        $this->assertNotNull($application);
        $this->assertSame(1, ($incomes = $application->incomes->where('kind_id', '12-28'))->count());
        $this->assertSame(1, DB::table('incomeables')->whereIn('income_id', $incomes->pluck('id'))->count());

        // Don't store the pacakge on successful ingest
        Storage::assertMissing("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_handles_self_employed_income()
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521440'),
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('incomes')
            ->firstWhere('guid', $response->json('application.guid'));

        $this->assertNotNull($application);
        $this->assertSame(1, ($incomes = $application->incomes->where('kind_id', '12-29'))->count());
        $this->assertSame(1, DB::table('incomeables')->whereIn('income_id', $incomes->pluck('id'))->count());

        // Don't store the pacakge on successful ingest
        Storage::assertMissing("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_handles_not_employed_income()
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521457-not-employed'),
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('incomes')
            ->firstWhere('guid', $response->json('application.guid'));

        $this->assertNotNull($application);
        $this->assertSame(1, ($incomes = $application->incomes->where('kind_id', '12-2'))->count());
        $this->assertSame(1, DB::table('incomeables')->whereIn('income_id', $incomes->pluck('id'))->count());

        // Don't store the pacakge on successful ingest
        Storage::assertMissing("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_handles_company_applicant_income()
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439-company-applicant'),
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('incomes')
            ->firstWhere('guid', $response->json('application.guid'));

        $this->assertNotNull($application);
        $this->assertSame(1, ($incomes = $application->incomes->where('kind_id', '12-30'))->count());
        $this->assertSame(1, DB::table('incomeables')->whereIn('income_id', $incomes->pluck('id'))->count());

        // Don't store the pacakge on successful ingest
        Storage::assertMissing("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    /** @test */
    public function it_handles_real_estate_asset_income()
    {
        Storage::fake();
        Event::fake(TriggeredService::class);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->postJson(route('run-service', 'lixi-transaction'), [
                'lixi' => $this->fixture('lixi/package/mycrm-2521439-company-applicant'),
            ])
            ->assertCreated();

        /** @var \App\Models\Application\Application $application */
        $application = Resources::getModel('applications')
            ->with('incomes')
            ->firstWhere('guid', $response->json('application.guid'));

        $this->assertNotNull($application);
        $this->assertSame(1, ($incomes = $application->assets()->whereHas('incomes', fn ($q) => $q->where('kind_id', '12-21')))->count());
        $this->assertSame(1, DB::table('assetables')->whereIn('asset_id', $incomes->pluck('id'))->count());

        // Don't store the pacakge on successful ingest
        Storage::assertMissing("lixi-request-{$response->headers->get('X-Request-ID')}");
    }

    public function invalidPackageProvider(): iterable
    {
        yield ['Empty' => [[]]];
        yield ['No content' => ['Package' => []]];
        yield ['No application' => ['Package' => ['Content' => []]]];
    }
}
