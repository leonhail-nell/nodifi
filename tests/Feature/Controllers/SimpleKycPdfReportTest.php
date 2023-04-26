<?php

namespace Tests\Feature\Controllers;

use App\Models\Application\KycLookup;
use Illuminate\Support\Facades\URL;
use Saloon;
use Sammyjo20\Saloon\Http\MockResponse;
use Tests\TenantedTestCase;

/**
 * @group SimpleKyc
 */
class SimpleKycPdfReportTest extends TenantedTestCase
{
    /** @test */
    public function it_redirects_to_the_simple_kyc_pdf_report()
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

    /** @test */
    public function it_requires_valid_signature_to_download_pdf()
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

    /** @test */
    public function it_returns_error_for_incomplete_lookup()
    {
        $this
            ->getJson(URL::signedRoute('kyc.reports.pdf.show', KycLookup::factory()->inProgress()->create()))
            ->assertBadRequest();
    }
}
