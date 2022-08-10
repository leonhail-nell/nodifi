<?php

namespace Tests\Unit\Helpers;

use App\Http\Helpers\LeadRelatedDataHelpers;
use App\Models\Application\Application;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LeadRelatedDataHelpersTest extends TenantedTestCase
{
    /** @test */
    public function it_correctly_identifies_tick_n_flick_apps()
    {
        /** @var \App\Models\Application\Application $application */
        $application = tap(FactoryHelpers::factory('applications')->create(), function (Application $application) {
            $application->leads()->save(
                FactoryHelpers::factory('leads')->state('tick-n-flick')->make()
            );
        });

        $this->assertSame('Tick n Flick', LeadRelatedDataHelpers::getReferralType($application));
    }

    /** @test */
    public function it_correctly_identifies_hybrid_apps()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create([
            'hybrid_tnf' => 1,
        ]);

        $this->assertSame('Hybrid', LeadRelatedDataHelpers::getReferralType($application));
    }

    /** @test */
    public function it_identifies_other_app_types()
    {
        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')->create();

        $this->assertSame('Co-Pilot', LeadRelatedDataHelpers::getReferralType($application));
    }

    /**
     * @test
     * @dataProvider leadChannelDataProvider
     */
    public function it_correctly_identifies_the_lead_channel(string $tenant, string $channel)
    {
        $originalDomains = tenant()->domains;

        tenant()->clearDomains()->addDomains("{$tenant}.localhost");

        $this->assertSame($channel, LeadRelatedDataHelpers::getChannel());

        tenant()->clearDomains()->addDomains($originalDomains);
    }

    public function leadChannelDataProvider(): iterable
    {
        yield 'Online Loans' => ['onlineloans', 'OLOANS'];
        yield 'Loan Market' => ['loanmarket', 'LMAF'];
        yield 'Plan' => ['plan', 'LMAF'];
        yield 'Choice' => ['choice', 'LMAF'];
        yield 'Fast' => ['fast', 'LMAF'];
        yield 'Nodifi' => ['nodifi', 'NODIFI'];
        yield 'Totally Random' => ['totallyrandom', 'NODIFI'];
    }
}
