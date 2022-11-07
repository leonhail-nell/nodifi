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

    /**
     * @test
     * @dataProvider loanTypeProvider
     */
    public function it_should_return_correct_record_type_id_for_loan_type(?string $loan_type, string $record_type_id)
    {
        $this->assertSame($record_type_id, LeadRelatedDataHelpers::getLeadRecordType($loan_type));
    }

    public function loanTypeProvider(): iterable
    {
        yield 'Asset Finance'       => ['Asset Finance', '0122e0000004Na2AAE'];
        yield 'Property Finance'    => ['Property Finance', '0122e0000004Na3AAE'];
        yield 'Unsecured'           => ['Unsecured', '0122e0000004Na4AAE'];
        yield 'Novated Lease'       => ['Novated Lease', '0122e0000004Na2AAE'];
        yield 'Null'                => [null, '0122e0000004Na2AAE'];
    }
}
