<?php

namespace Tests\Feature\Controllers\PrivacyDisclosures;

use App\Models\Application\Application;
use App\Models\Application\Group;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('DocumentGeneration', 'DocumentGeneration-BrokerageAndOriginationFeeInvoice');

it('can download pdf with valid BSB number', function (string $bsbNumber) {
    Passport::actingAs($user = $this->resolveActor('user'));

    $app = Application::factory()
        ->owned($user)
        ->for(Group::factory()->canOwnApplications()->withThemeLogo('some/path'))
        ->create();

    getJson(route('api.v2.documents.brokerage-and-origination-invoice.download', [
        'applicationGuid' => $app->guid,
        'invoiceType' => ['Brokerage'],
        'lenderSlug' => 'first-mac',
        'invoiceTo' => 'Customer',
        'invoiceDate' => '2025-03-18',
        'invoiceReference' => 'ref123',
        'lineItems' => [
            [
                'type' => 'Brokerage',
                'description' => 'Brokerage Fee - Test Document',
                'priceIncGst' => '1325.46',
            ],
        ],
        'priceIncGst' => '1325.46',
        'accountName' => 'Viancs Bank',
        'accountBsb' => $bsbNumber,
        'accountNumber' => '999994',
    ]))
        ->assertOk();
})->with([
    'pure numbers' => ['123456'],
    'with hypen' => ['123-456'],
    'with space' => ['123 456'],
]);
