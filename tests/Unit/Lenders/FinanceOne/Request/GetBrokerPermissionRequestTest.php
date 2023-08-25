<?php

namespace Tests\Unit\Lenders\FinanceOne\Request;

use App\Lenders\Integrations\FinanceOne\Enum\Aggregator;
use App\Lenders\Integrations\FinanceOne\Requests\GetBrokerPermissionRequest;
use App\Models\Application\ConnectorType;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Request
 */
final class GetBrokerPermissionRequestTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider aggregatorProvider
     */
    public function it_returns_list_of_allowed_brokers(
        array $credentials
    ) {
        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::FINANCE_ONE);
        $connector = $connectorType->makeCredentials($credentials);

        $request = GetBrokerPermissionRequest::make($connector)
            ->send();

        $this->assertInstanceOf(Aggregator::class, $connector->aggregator);
        $this->assertMatchesJsonSnapshot(
            $request->json()
        );
    }

    public function aggregatorProvider(): iterable
    {
        yield 'Nodifi' => [
            ['aggregator' => 'nodifi', 'broker-id' => 'BE-JJOHN'],
        ];
        yield 'LMG' => [
            ['aggregator' => 'lmg', 'broker-id' => 'BE-ATHO'],
        ];
    }
}
