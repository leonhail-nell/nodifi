<?php

namespace Tests\Feature;

use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Credentials\NowFinance;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group LenderConnectors
 */
class ApplicationLenderCredentialsTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_can_resolve_default_lender_credentials_for_an_assister_application()
    {
        config(['services.now-finance' => [
            'token-key' => 'the-token-key',
        ]]);

        /** @var \App\Models\Application\Application $application */
        $application = FactoryHelpers::factory('applications')
            ->states('target-assister', 'with-loan-selected-lender-now-finance')
            ->create();

        /** @var \App\Nodifi\Lenders\Credentials\NowFinance $credentials */
        $credentials = Credentials::forApplication($application);

        $this->assertInstanceOf(NowFinance::class, $credentials);
        $this->assertSame('the-token-key', $credentials->tokenKey);
    }
}
