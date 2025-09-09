<?php

namespace Tests;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use Database\Seeders\Scenarios\SubmissionScenarioSeeder;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\HasNodifi;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\ManagesViteAssets;
use Tests\Concerns\MocksForrest;

abstract class TenantedTestCase extends TestCase
{
    use AuthenticatesApiUsers;
    use HasNodifi;
    use HasPayloads;
    use ManagesViteAssets;
    use MocksForrest;

    protected function setUp(): void
    {
        parent::setUp();

        // Don't try to resolve frontend assets. They will not exist.
        $this->withoutTenantedVite();

        // Don't use the ThrottleRequests middleware, as we will otherwise hit limits. Repeatedly.
        $this->withoutMiddleware([
            ThrottleRequests::class,
        ]);

        // Don't send any SalesForce requests by default. Subsequent calls will override the default mock.
        $this->mockForrest(binding: 'forrest');
        $this->mockForrest(binding: 'forrest.levin');
        $this->mockForrest(binding: 'forrest.nodificrm');
        $this->mockForrest(binding: 'forrest.psp');

        // Don't create box folder when applications are created
        Queue::fake([
            CreateFoldersForApplication::class,
        ]);
    }

    /**
     * @param  class-string<\Database\Seeders\Tests\Lenders\SubmissionScenarioSeeder>  $seeder
     */
    protected function seedScenario(string $seeder, ?LenderSlug $target = null): Application
    {
        return tap(new $seeder(), function (SubmissionScenarioSeeder $seeder) use ($target) {
            $seeder->__invoke([$target]);
        })->application()->refresh();
    }

    protected function setupPlatformDomain(string $domain): void
    {
        URL::useOrigin("http://{$domain}");
    }
}
