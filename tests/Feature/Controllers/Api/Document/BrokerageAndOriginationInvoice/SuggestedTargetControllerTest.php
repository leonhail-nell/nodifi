<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Document\BrokerageAndOriginationInvoice;

use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\AssertsApiEndpoints;
use Tests\TenantedTestCase;

#[Group('Documents')]
class SuggestedTargetControllerTest extends TenantedTestCase
{
    use AssertsApiEndpoints;

    #[Test]
    public function it_returns_suggested_target(): void
    {
        $application = Application::factory()->create();

        $this
            ->getJson(
                route('api.v2.documents.brokerage-and-origination-invoice.suggested-target', [
                    'applicationGuid' => $application->guid,
                    'invoiceType' => BrokerageAndOriginationInvoiceType::Brokerage->value,
                    'lenderSlug' => LenderSlug::Plenti->value,
                ]),
                $this->authenticateAs($this->resolveActor('admin'))
            )
            ->assertOk()
            ->assertJsonStructure([
                'target',
            ]);
    }

    #[Test]
    public function it_validates_the_suggested_target_request(): void
    {
        $this->assertValidation(
            'get',
            route('api.v2.documents.brokerage-and-origination-invoice.suggested-target'),
            $this->resolveActor('admin'),
            [],
            [
                'applicationGuid',
                'invoiceType',
                'lenderSlug',
            ]
        );
    }

    #[Test]
    public function it_authenticates_the_suggested_target_endpoint(): void
    {
        $this->assertAuthentication('get', route('api.v2.documents.brokerage-and-origination-invoice.suggested-target'));
    }

    #[Test]
    public function it_authorises_the_suggested_target_endpoint(): void
    {
        $application = Application::factory()->create();

        $this->assertAuthorisation(
            'get',
            route('api.v2.documents.brokerage-and-origination-invoice.suggested-target', [
                'applicationGuid' => $application->guid,
                'invoiceType' => BrokerageAndOriginationInvoiceType::Brokerage->value,
                'lenderSlug' => LenderSlug::Plenti->value,
            ]),
            $this->resolveActor('user')
        );
    }
}
