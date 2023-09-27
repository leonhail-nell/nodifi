<?php

namespace Tests\Feature\LenderIntegrations\Wisr;

use App\Lenders\Integrations\Wisr\Requests\GetPartners;
use Illuminate\Http\Response;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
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
            email: 'elliot.bloem@nodifi.test'
        ))->send();

        $this->assertMatchesSnapshot($response->dto()[0]);
    }

    /** @test */
    public function it_can_get_results_for_all_partner_ids()
    {
        Saloon::fake([
            GetPartners::class => MockResponse::fixture('getpartners'),
        ]);

        Passport::actingAs($this->resolveActor('admin'));

        $response = $this
            ->get(route('wisr.partners', ['email' => 'elliot.bloem@nodifi.test']))
            ->assertOk();

        $this->assertMatchesSnapshot($response->json());
    }

    /** @test */
    public function it_handles_a_failure_in_response()
    {
        Saloon::fake([
            GetPartners::class => MockResponse::make('', Response::HTTP_NOT_FOUND),
        ]);

        $this->assertEmpty(
            GetPartners::make('testing', 'elliot.bloem@nodifi.test')->send()->dto()
        );
    }
}
