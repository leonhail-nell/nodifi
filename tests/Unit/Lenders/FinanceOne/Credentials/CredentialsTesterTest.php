<?php

declare(strict_types=1);

namespace Tests\Unit\Lenders\FinanceOne\Credentials;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\FinanceOne\Credentials\CredentialsTester;
use App\Lenders\Integrations\FinanceOne\Enum\Aggregator;
use App\Models\Application\ConnectorType;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Credentials
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Credentials
 */
final class CredentialsTesterTest extends ApplicationSubmissionTest
{
    /**
     * @test
     *
     * @dataProvider accessTokenProvider
     */
    public function it_correctly_validates_the_access_token(
        array $actualCredentials,
        array $expectedCredentials,
        bool $expected
    ): void {
        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::FINANCE_ONE);
        $credentials = $connectorType->makeCredentials($actualCredentials);

        $this->assertEqualsCanonicalizing($expectedCredentials, $credentials->toArray());

        $this->assertSame($expected, App::make(CredentialsTester::class, [
            'credentials' => $credentials,
        ])->test());
    }

    /**
     * @test
     *
     * @dataProvider aggregatorProvider
     */
    public function it_correctly_sets_aggregator(
        array $actualCredentials,
        Aggregator $aggregator,
        bool $expected
    ): void {
        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::FINANCE_ONE);
        $credentials = $connectorType->makeCredentials($actualCredentials);

        $this->assertInstanceOf(Aggregator::class, $credentials->aggregator);
        $this->assertSame($aggregator, $credentials->aggregator);
        $this->assertSame($expected, App::make(CredentialsTester::class, [
            'credentials' => $credentials,
        ])->test());
    }

    /**
     * @test
     *
     * @dataProvider invalidDataProvider
     */
    public function it_validates_credential_fields(
        string $errorMessage,
        array $actualCredentials,
    ): void {
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessageMatches($errorMessage);

        ConnectorType::firstWhere('slug', ConnectorType::FINANCE_ONE)->makeCredentials($actualCredentials);
    }

    /**
     * @test
     *
     * @dataProvider brokerProvider
     */
    public function it_identifies_invalid_broker_id(
        ?string $brokerId,
        bool $expected
    ): void {
        $connectorType = ConnectorType::firstWhere('slug', ConnectorType::FINANCE_ONE);
        $credentials = $connectorType->makeCredentials([
            'aggregator' => 'nodifi',
            'broker-id' => $brokerId,
        ]);

        $this->assertSame($expected, App::make(CredentialsTester::class, [
            'credentials' => $credentials,
        ])->test());
    }

    public function accessTokenProvider(): iterable
    {
        yield 'Valid Broker Id using Nodifi' => [
            ['aggregator' => 'nodifi', 'broker-id' => 'BE-JJOHN'],
            ['aggregator' => 'nodifi', 'broker-id' => 'BE-JJOHN'],
            true,
        ];
        yield 'Valid Broker Id using LMG' => [
            ['aggregator' => 'lmg', 'broker-id' => 'BE-ATHO'],
            ['aggregator' => 'lmg', 'broker-id' => 'BE-ATHO'],
            true,
        ];
        yield 'Empty string Aggregator' => [
            ['aggregator' => '', 'broker-id' => 'BE-JJOHN'],
            ['aggregator' => 'nodifi', 'broker-id' => 'BE-JJOHN'],
            true,
        ];
        yield 'Null Aggregator' => [
            ['aggregator' => null, 'broker-id' => 'BE-JJOHN'],
            ['aggregator' => 'nodifi', 'broker-id' => 'BE-JJOHN'],
            true,
        ];
        yield 'No Aggregator' => [
            ['broker-id' => 'BE-JJOHN'],
            ['aggregator' => 'nodifi', 'broker-id' => 'BE-JJOHN'],
            true,
        ];
    }

    public function aggregatorProvider(): iterable
    {
        yield 'Nodifi' => [
            ['aggregator' => 'nodifi', 'broker-id' => 'BE-JJOHN'],
            Aggregator::Nodifi,
            true,
        ];
        yield 'LMG' => [
            ['aggregator' => 'lmg', 'broker-id' => 'BE-ATHO'],
            Aggregator::LMG,
            true,
        ];
        yield 'Invalid' => [
            ['aggregator' => 'whoareyou', 'broker-id' => 'BE-JJOHN'],
            Aggregator::Nodifi,
            true,
        ];
        yield 'Null' => [
            ['aggregator' => null, 'broker-id' => 'BE-JJOHN'],
            Aggregator::Nodifi,
            true,
        ];
    }

    public function invalidDataProvider(): iterable
    {
        yield 'Empty string broker id' => [
            '/The broker ID field is required./',
            ['aggregator' => 'nodifi', 'broker-id' => ''],
        ];
        yield 'Null broker id' => [
            '/The broker ID field is required./',
            ['aggregator' => 'nodifi', 'broker-id' => null],
        ];
        yield 'No broker id' => [
            '/The broker ID field is required./',
            ['aggregator' => 'nodifi'],
        ];
        yield 'Invalid type for broker id' => [
            '/The broker ID must be a string./',
            ['aggregator' => 'nodifi', 'broker-id' => 1234],
        ];
    }

    public function brokerProvider(): iterable
    {
        yield 'Valid Broker' => ['BE-JJOHN', true];
        yield 'Invalid Broker' => ['BE-MAY', false];
    }
}
