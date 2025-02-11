<?php

namespace Tests\Feature\Controllers;

use App\Models\Application\KycLookup;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Saloon;
use Saloon\Http\Faking\MockResponse;
use Tests\TenantedTestCase;

#[Group('SimpleKyc')]
class SimpleKycPdfReportTest extends TenantedTestCase
{
    #[Test]
    public function it_redirects_to_the_simple_kyc_pdf_report(): void
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-getAllReports-example'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-getReport-example'), 200),
        ]);

        $lookup = KycLookup::factory()->complete()->create([
            'guid' => 'ABC123',
            'entity' => 'A Test Company',
            'abn' => '88114944820',
            'acn' => '114944820',
        ]);

        $this
            ->get(URL::signedRoute('kyc.reports.pdf.show', $lookup))
            ->assertDownload('KYC-ABC123-a-test-company.pdf');
    }

    #[Test]
    public function it_requires_valid_signature_to_download_pdf(): void
    {
        $lookup = KycLookup::factory()->complete()->create([
            'guid' => 'ABC123',
            'entity' => 'A Test Company',
            'abn' => '88114944820',
            'acn' => '114944820',
        ]);

        $this
            ->get(route('kyc.reports.pdf.show', $lookup))
            ->assertForbidden();
    }

    #[Test]
    public function it_returns_error_for_incomplete_lookup(): void
    {
        $this
            ->getJson(URL::signedRoute('kyc.reports.pdf.show', KycLookup::factory()->inProgress()->create()))
            ->assertUnprocessable();
    }
}
