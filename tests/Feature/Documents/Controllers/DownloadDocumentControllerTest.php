<?php

declare(strict_types=1);

use App\Enums\Documents\BrokerageAndOriginationInvoiceTarget;
use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\LenderSlug;
use App\Http\Controllers\Pages\Documents\BrokerageAndOriginationFeeInvoice\DownloadDocumentController;
use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('Enablement', 'Brokerage And Origination Invoice Fee');

describe(DownloadDocumentController::class, function () {
    it('authenticates the brokerage and origination invoice fee', function () {
        $application = Application::factory()->owned()->create();

        getJson(route('api.v2.documents.brokerage-and-origination-invoice.download', $application->guid))
            ->assertUnauthorized();
    });

    it('fails to download brokerage and origination invoice fee pdf for application with invalid application guid', function () {
        Passport::actingAs(test()->resolveActor('user'));

        getJson(route('api.v2.documents.brokerage-and-origination-invoice.download', [
            'applicationGuid' => 'invalid guid',
            'invoiceType' => BrokerageAndOriginationInvoiceType::Brokerage,
            'lenderSlug' => LenderSlug::Westpac,
            'invoiceTo' => BrokerageAndOriginationInvoiceTarget::Customer,
            'invoiceDate' => '02-02-2001',
            'invoiceReference' => '#NULL-FOO',
            'lineItemDescription' => 'Beep Boop',
            'priceIncGst' => 20000,
            'accountName' => 'Test',
            'accountBsb' => '1235',
            'accountNumber' => '2323223',
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'applicationGuid',
            );
    });

    it('fails to downloads brokerage and origination invoice fee pdf for application with invalid data', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        getJson(route('api.v2.documents.brokerage-and-origination-invoice.download', [
            'applicationGuid' => $application->guid,
            'invoiceType' => 'invalid data',
            'lenderSlug' => 'invalid data',
            'invoiceTo' => 'invalid data',
            'invoiceDate' => '02-02-2001',
            'invoiceReference' => '#NULL-FOO',
            'lineItemDescription' => 'Beep Boop',
            'priceIncGst' => 20000,
            'accountName' => 'Test',
            'accountBsb' => '1235',
            'accountNumber' => '2323223',
        ]))
            ->assertUnprocessable()
            ->assertValidationFields(
                'invoiceType',
                'lenderSlug',
                'invoiceTo',
            );
    });

    it('downloads brokerage and origination invoice fee pdf for application with empty payee details', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        getJson(route('api.v2.documents.brokerage-and-origination-invoice.download', [
            'applicationGuid' => $application->guid,
            'invoiceType' => BrokerageAndOriginationInvoiceType::Brokerage,
            'lenderSlug' => LenderSlug::Westpac,
            'invoiceTo' => BrokerageAndOriginationInvoiceTarget::Customer,
            'invoiceDate' => '02-02-2001',
            'invoiceReference' => '#NULL-FOO',
            'lineItemDescription' => 'Beep Boop',
            'priceIncGst' => 20000,
            'accountName' => null,
            'accountBsb' => null,
            'accountNumber' => null,
        ]))
            ->assertOk()
            ->assertDownload();
    })->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('downloads brokerage and origination invoice fee pdf for application with valid data', function () {
        Passport::actingAs($user = test()->resolveActor('user'));

        $application = Application::factory()->owned($user)->create();

        getJson(route('api.v2.documents.brokerage-and-origination-invoice.download', [
            'applicationGuid' => $application->guid,
            'invoiceType' => BrokerageAndOriginationInvoiceType::Brokerage,
            'lenderSlug' => LenderSlug::Westpac,
            'invoiceTo' => BrokerageAndOriginationInvoiceTarget::Customer,
            'invoiceDate' => '02-02-2001',
            'invoiceReference' => '#NULL-FOO',
            'lineItemDescription' => 'Beep Boop',
            'priceIncGst' => 20000,
            'accountName' => 'Test',
            'accountBsb' => '1235',
            'accountNumber' => '2323223',
        ]))
            ->assertOk()
            ->assertDownload();
    })->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );
});
