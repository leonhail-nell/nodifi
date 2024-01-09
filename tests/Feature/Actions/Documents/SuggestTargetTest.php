<?php

declare(strict_types=1);

use App\Actions\Documents\SuggestTarget;
use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Documents');

it('suggests the correct target', function () {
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

    expect($results)->toMatchSnapshot();
});
