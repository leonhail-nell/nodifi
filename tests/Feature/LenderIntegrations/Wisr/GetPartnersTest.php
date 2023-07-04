<?php

namespace Tests\Feature\LenderIntegrations\Wisr;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Partner;
use App\Lenders\Integrations\Wisr\Requests\GetPartners;
use Laravel\Passport\Passport;
use Sammyjo20\Saloon\Http\MockResponse;
use Sammyjo20\SaloonLaravel\Saloon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class GetPartnersTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_can_get_a_partner_from_email()
    {
        Saloon::fake([
            GetPartners::class => MockResponse::fixture('getpartners'),
        ]);

        $response = (new GetPartners(
            partnerCompanyId: config('services.wisr.partner-company-id'),
            email: 'elliot.bloem@nodifi.com.au'
        ))->send();

        /** @var Partner $partner */
        $partner = $response->dto()[0];

        $this->assertMatchesSnapshot($partner);
    }

    /** @test */
    public function it_can_get_results_for_all_partner_ids()
    {
        Saloon::fake([
            GetPartners::class => MockResponse::fixture('getpartners'),
        ]);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this->get(route('wisr.partners', ['email' => 'elliot.bloem@nodifi.com.au']));

        $response->assertOk();

        $this->assertMatchesSnapshot($response->json());
    }
}
