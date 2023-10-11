<?php

declare(strict_types=1);

namespace Tests\Feature\Lenders\SubmitApplication;

use App\Lenders\Integrations\Plenti\Requests\SubmitApplicationRequest;
use App\Models\Application\ConnectorType;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Database\Seeders\Tests\SubmittableConsumerApplicationsTestSeeder;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Facades\Saloon;
use Tests\Feature\Lenders\SubmitApplicationTest;

/**
 * @group Lenders
 * @group Lenders-Plenti
 */
class PlentiSubmitApplicationTest extends SubmitApplicationTest
{
    /**
     * @test
     *
     * @param  (callable(): \App\Nodifi\Enum\Values\ApplicationTarget)  $target
     *
     * @dataProvider consumerLenderProvider
     */
    public function it_submits_a_consumer_application(
        string $applicationGuid,
        string $connectorTypeSlug,
        callable $target,
        ?string $fileName = null
    ): void {
        Saloon::fake([
            SubmitApplicationRequest::class => MockResponse::fixture("plenti/{$applicationGuid}-{$connectorTypeSlug}-{$target()->label}"),
        ]);

        parent::it_submits_a_consumer_application($applicationGuid, $connectorTypeSlug, $target, $fileName);
    }

    /**
     * @test
     *
     * @dataProvider commercialLenderProvider
     */
    public function it_submits_a_commercial_application(
        string $applicationGuid,
        ?string $fileName = null
    ): void {
        $this->markTestSkipped('Plenti does not support commercial applications.');
    }

    public function consumerLenderProvider(): iterable
    {
        yield 'Plenti Secured - Direct - Owner' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI,
            ConnectorType::PLENTI_SECURED,
            fn () => ApplicationTarget::lender(),
        ];

        yield 'Plenti Secured - Assister - Credit Officer' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI,
            ConnectorType::PLENTI_SECURED,
            fn () => ApplicationTarget::assister(),
        ];

        yield 'Plenti Unsecured - Direct - Owner' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI,
            ConnectorType::PLENTI_UNSECURED,
            fn () => ApplicationTarget::lender(),
        ];

        yield 'Plenti Unsecured - Assister - Credit Officer' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI,
            ConnectorType::PLENTI_UNSECURED,
            fn () => ApplicationTarget::assister(),
        ];
    }

    public function invalidConsumerLenderProvider(): iterable
    {
        yield 'Plenti Unsecured' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_UNSECURED_PLENTI,
            'firstName',
        ];

        yield 'Plenti Secured' => [
            SubmittableConsumerApplicationsTestSeeder::APPLICATION_SECURED_PLENTI,
            'firstName',
        ];
    }

    public function commercialLenderProvider(): iterable
    {
        return [];
    }
}
