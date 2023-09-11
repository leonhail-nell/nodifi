<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\FinanceOne\Requests\SubmitDocumentRequest;
use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group SubmitApplication
 * @group SubmitApplicationRequests
 */
class FinanceOneDocumentRequestTest extends TenantedTestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    public function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2023-05-08');

        $this->seed(SubmittableConsumerApplicationsTestSeeder::class);

        Storage::fake();
    }

    /** @test */
    public function it_correctly_gets_x_api_key_from_default_headers()
    {
        $application = Application::firstWhere('guid', SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_FINANCE_ONE);

        $request = new SubmitDocumentRequest($application->lenderSubmission);

        $this->assertSame($request->defaultHeaders()['x-api-key'], config('services.finance-one.nodifi.x-api-key'));
    }
}
