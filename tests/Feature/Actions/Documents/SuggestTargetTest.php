<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Documents;

use App\Actions\Documents\SuggestTarget;
use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Documents
 */
class SuggestTargetTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_suggests_the_correct_target()
    {
        $consumerApplication = Application::factory()->consumerIndividual()->create();
        $commercialApplication = Application::factory()->commercialEntity()->create();

        $action = $this->app->make(SuggestTarget::class);

        $results = [];

        foreach (LenderSlug::cases() as $lender) {
            foreach (BrokerageAndOriginationInvoiceType::cases() as $invoiceType) {
                $results[] = [
                    "{$invoiceType->value}-{$lender->value}-consumer" => $action->__invoke($invoiceType, $lender, $consumerApplication),
                    "{$invoiceType->value}-{$lender->value}-commercial" => $action->__invoke($invoiceType, $lender, $commercialApplication),
                ];
            }
        }

        $this->assertMatchesSnapshot($results);
    }
}
