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
class SimpleKycTreeReportTest extends TenantedTestCase
{
    /** @test */
    public function it_redirects_to_the_simple_kyc_pdf_report()
    {
        Saloon::fake([
            MockResponse::make($this->fixture('simplekyc-verify-api-response-login-ok'), 200),
            MockResponse::make($this->fixture('simplekyc-verify-api-response-getApplicationData-example'), 200),
        ]);

        $lookup = KycLookup::factory()->complete()->create([
            'entity' => 'SIMPLE CO PTY LTD',
            'abn' => '88114944820',
            'acn' => '114944820',
        ]);

        $this
            ->get(URL::signedRoute('kyc.reports.tree.show', $lookup))
            ->assertRedirect('https://customer.simplekyc.com/autologin/33?expires=2247183148&path=S-BFUQ4STUF0MNtmRCFVUtM1LpBXYtLWZyR3L-S&signature=68a0227931a3e1esefraeb37935699bd64420e41b290f15f3aa57f6e21715ef0');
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
            ->get(route('kyc.reports.tree.show', $lookup))
            ->assertForbidden();
    }

    /** @test */
    public function it_returns_error_for_incomplete_lookup()
    {
        $this
            ->getJson(URL::signedRoute('kyc.reports.tree.show', KycLookup::factory()->inProgress()->create()))
            ->assertBadRequest();
    }
}
