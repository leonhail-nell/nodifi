<?php

declare(strict_types=1);

namespace Tests\Feature\Documents;

use App\Documents\BrokerageAndOriginationFeeInvoice;
use App\Enums\Documents\BrokerageAndOriginationInvoiceTarget;
use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Database\Seeders\Scenarios\SoleTraderWithDealerMotorVehicleSale;
use Illuminate\Support\Facades\Date;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

/**
 * @group Documents
 */
class BrokerageAndOriginationFeeInvoiceTest extends TenantedTestCase
{
    use MatchesSnapshots;
    use MocksSnowflakes;

    protected function setUp(): void
    {
        $this->travelTo('2020-01-01');

        parent::setUp();
    }

    /**
     * @test
     *
     * @dataProvider itMapsDataForManyApplicationTypesDataProvider
     */
    public function it_maps_data_for_many_application_types(
        callable $createApplication,
    ): void {
        $application = $createApplication();

        $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
            application: $application,
            invoiceType: BrokerageAndOriginationInvoiceType::Brokerage,
            lenderSlug: LenderSlug::Westpac,
            invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
            invoiceDate: Date::now(),
            invoiceReference: '#REF-123',
            lineItemDescription: 'Brokerage Fee - Customer Invoice',
            priceIncGst: Money::make(123.45),
            accountName: 'TRUST OF THE TESTY TEST',
            accountBsb: '123 456',
            accountNumber: '1234 5678'
        );

        $brokerageForLenderDocument = new BrokerageAndOriginationFeeInvoice(
            application: $application,
            invoiceType: BrokerageAndOriginationInvoiceType::Brokerage,
            lenderSlug: LenderSlug::Westpac,
            invoiceTo: BrokerageAndOriginationInvoiceTarget::Lender,
            invoiceDate: Date::now(),
            invoiceReference: '#WES-123',
            lineItemDescription: 'Brokerage Fee - Lender Invoice',
            priceIncGst: Money::make(12.89),
            accountName: 'TRUST OF THE TESTY TEST',
            accountBsb: '123 456',
            accountNumber: '1234 5678'

        );

        $originationForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
            application: $application,
            invoiceType: BrokerageAndOriginationInvoiceType::Origination,
            lenderSlug: LenderSlug::Westpac,
            invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
            invoiceDate: Date::now(),
            invoiceReference: '#CUS-123',
            lineItemDescription: 'Origination Fee - Customer Invoice',
            priceIncGst: Money::make(22.22),
            accountName: 'TRUST OF THE TESTY TEST',
            accountBsb: '123 456',
            accountNumber: '1234 5678'

        );

        $originationForLenderDocument = new BrokerageAndOriginationFeeInvoice(
            application: $application,
            invoiceType: BrokerageAndOriginationInvoiceType::Origination,
            lenderSlug: LenderSlug::Westpac,
            invoiceTo: BrokerageAndOriginationInvoiceTarget::Lender,
            invoiceDate: Date::now(),
            invoiceReference: '#LEN-123',
            lineItemDescription: 'Origination Fee - Lender Invoice',
            priceIncGst: Money::make(110.00),
            accountName: 'TRUST OF THE TESTY TEST',
            accountBsb: '123 456',
            accountNumber: '1234 5678'

        );

        $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $brokerageForCustomerDocument);
        $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $brokerageForLenderDocument);
        $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $originationForCustomerDocument);
        $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $originationForLenderDocument);
        $this->assertMatchesSnapshot($this->removeEnvironmentData($brokerageForCustomerDocument->data()));
        $this->assertMatchesSnapshot($this->removeEnvironmentData($brokerageForLenderDocument->data()));
        $this->assertMatchesSnapshot($this->removeEnvironmentData($originationForCustomerDocument->data()));
        $this->assertMatchesSnapshot($this->removeEnvironmentData($originationForLenderDocument->data()));
    }

    /** @test */
    public function it_handles_null_applicant(): void
    {
        $document = new BrokerageAndOriginationFeeInvoice(
            application: Application::factory()->create(),
            invoiceType: BrokerageAndOriginationInvoiceType::Brokerage,
            lenderSlug: LenderSlug::Westpac,
            invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
            invoiceDate: Date::now(),
            invoiceReference: '#NULL-FOO',
            lineItemDescription: 'Beep Boop',
            priceIncGst: Money::make(123.45),
            accountName: 'TRUST OF THE TESTY TEST',
            accountBsb: '123 456',
            accountNumber: '1234 5678'

        );

        $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $document);
        $this->assertMatchesSnapshot($this->removeEnvironmentData($document->data()));
    }

    /** @test */
    public function it_creates_drafts(): void
    {
        $document = new BrokerageAndOriginationFeeInvoice(
            application: Application::factory()->create(),
            invoiceType: BrokerageAndOriginationInvoiceType::Brokerage,
            lenderSlug: LenderSlug::Westpac,
            invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
            invoiceDate: Date::now(),
            invoiceReference: '',
            lineItemDescription: '',
            priceIncGst: Money::make(123.45),
            isDraft: true,
            accountName: 'TRUST OF THE TESTY TEST',
            accountBsb: '123 456',
            accountNumber: '1234 5678'

        );

        $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $document);
        $this->assertEquals(true, $document->data()['isDraft']);
    }

    public function itMapsDataForManyApplicationTypesDataProvider(): iterable
    {
        yield [
            fn () => $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class),
        ];

        yield [
            fn () => $this->seedScenario(SoleTraderWithDealerMotorVehicleSale::class),
        ];
    }

    private function removeEnvironmentData(array $data)
    {
        unset($data['logoPath']);

        return $data;
    }
}
