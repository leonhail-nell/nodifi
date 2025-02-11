<?php

namespace Tests\Feature\Lenders\Requests\SubmitApplication;

use App\Lenders\Integrations\FinanceOne\Requests\SubmitDocumentRequest;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\Consumer\FinanceOneSeeder;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

#[Group('Lenders')]
#[Group('SubmitApplication')]
#[Group('SubmitApplicationRequests')]
class FinanceOneDocumentRequestTest extends TenantedTestCase
{
    use HasPayloads;
    use MatchesSnapshots;
    use MocksSnowflakes;

    protected function setUp(): void
    {
        $this->travelTo('2023-05-08');

        parent::setUp();

        $this->seed(FinanceOneSeeder::class);

        Storage::fake();
    }

    #[Test]
    public function it_correctly_gets_x_api_key_from_default_headers(): void
    {
        $application = Application::firstWhere('guid', FinanceOneSeeder::APPLICATION_SECURED_FINANCE_ONE);

        $request = new SubmitDocumentRequest($application->lenderSubmission);

        $this->assertSame($request->defaultHeaders()['x-api-key'], config('services.finance-one.nodifi.x-api-key'));
    }
}
