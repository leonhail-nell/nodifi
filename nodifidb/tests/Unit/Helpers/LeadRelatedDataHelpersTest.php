<?php

namespace Tests\Unit\Helpers;

use App\Http\Helpers\LeadRelatedDataHelpers;
use App\Models\Application\Application;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

class LeadRelatedDataHelpersTest extends TenantedTestCase
{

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
