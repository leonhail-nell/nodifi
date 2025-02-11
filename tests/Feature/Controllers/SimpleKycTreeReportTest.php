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
class SimpleKycTreeReportTest extends TenantedTestCase
{
    #[Test]
    public function it_redirects_to_the_simple_kyc_pdf_report(): void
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
            ->get(route('kyc.reports.tree.show', $lookup))
            ->assertForbidden();
    }

    #[Test]
    public function it_returns_error_for_incomplete_lookup(): void
    {
        $this
            ->getJson(URL::signedRoute('kyc.reports.tree.show', KycLookup::factory()->inProgress()->create()))
            ->assertUnprocessable();
    }
}
