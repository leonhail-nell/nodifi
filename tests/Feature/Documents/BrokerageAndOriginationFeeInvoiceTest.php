<?php

declare(strict_types=1);

namespace Tests\Feature\Documents;

use App\Documents\BrokerageAndOriginationFeeInvoice;
use App\Documents\DataTransferObjects\BrokerageAndOriginationFeeInvoice\InvoiceItem;
use App\Enums\Applications\ProductType;
use App\Enums\Documents\BrokerageAndOriginationInvoiceTarget;
use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Nodifi\Money\Money;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Database\Seeders\Scenarios\SoleTraderWithDealerMotorVehicleSale;
use Illuminate\Support\Facades\Date;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Documents');

beforeEach(function () {
    $this->travelTo('2017-06-15');
});

it('maps data for many application types', function (
    callable $createApplication,
): void {
    $application = $createApplication()->refresh();

    $application->group()->associate(Group::factory()->canOwnApplications()->withBankDetails()->create());
    $application->save();

    $application->primaryBusiness()?->update([
        'business_legal_name' => null,
    ]);

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    $brokerageForLenderDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Lender,
        invoiceDate: Date::now(),
        invoiceReference: '#WES-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Lender Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    $originationForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#CUS-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Origination,
                description: 'Origination Fee - Lender Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    $originationForLenderDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Lender,
        invoiceDate: Date::now(),
        invoiceReference: '#LEN-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Origination,
                description: 'Origination Fee - Lender Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $brokerageForCustomerDocument);
    $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $brokerageForLenderDocument);
    $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $originationForCustomerDocument);
    $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $originationForLenderDocument);
    expect(removeEnvironmentData($brokerageForCustomerDocument->data()))->toMatchSnapshot();
    expect(removeEnvironmentData($brokerageForLenderDocument->data()))->toMatchSnapshot();
    expect(removeEnvironmentData($originationForCustomerDocument->data()))->toMatchSnapshot();
    expect(removeEnvironmentData($originationForLenderDocument->data()))->toMatchSnapshot();
})->with([
    fn () => test()->seedScenario(CompanyWithPrivateMotorVehicleSale::class),
    fn () => test()->seedScenario(SoleTraderWithDealerMotorVehicleSale::class),
]);

it('handles null applicant', function () {
    $application = Application::factory()->create();
    $application->group()->associate(Group::factory()->canOwnApplications()->withBankDetails()->create());
    $application->save();

    $document = new BrokerageAndOriginationFeeInvoice(
        application: $application->refresh(),
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#NULL-FOO',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $document);
    expect(removeEnvironmentData($document->data()))->toMatchSnapshot();
});

it('handles null lender address', function () {
    $application = Application::factory()->consumerIndividual()->create();

    Lender::firstWhere('slug', LenderSlug::Westpac)->address()->delete();

    $document = new BrokerageAndOriginationFeeInvoice(
        application: $application->refresh(),
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Lender,
        invoiceDate: Date::now(),
        invoiceReference: '#NULL-FOO',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect($document->data()['invoiceToAddress'])->toBe('');
});

it('handles null customer address', function () {
    $application = Application::factory()->consumerIndividual()->create();

    $application->primaryApplicant()->occupancies()->delete();

    $document = new BrokerageAndOriginationFeeInvoice(
        application: $application->refresh(),
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#NULL-FOO',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect($document->data()['invoiceToAddress'])->toBe('[No Applicant Address]');
});

it('creates drafts', function () {
    $application = Application::factory()->create();
    $application->group()->associate(Group::factory()->canOwnApplications()->withBankDetails()->create());
    $application->save();

    $document = new BrokerageAndOriginationFeeInvoice(
        application: $application->refresh(),
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        isDraft: true,
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678',
    );

    $this->assertInstanceOf(BrokerageAndOriginationFeeInvoice::class, $document);
    $this->assertEquals(true, $document->data()['isDraft']);
});

it('maps broker group details', function (): void {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class);

    $application->group()->associate(Group::factory()->canOwnApplications()->withBrokerDetails()->create());
    $application->save();

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect(removeEnvironmentData($brokerageForCustomerDocument->data()))
        ->businessName->toBe('Vianca Industrial Group LTD')
        ->businessAbn->toBe('ABN: 15624191082')
        ->businessAddress1->toBe('29 Chambers Avenue')
        ->businessAddress2->toBe('Richmond QLD 4000');
});

it('correctly sets client name', function (
    callable $createApplication,
    string $expectedClientName,
): void {
    $application = $createApplication()->refresh();

    if (filled($application->primaryApplicant())) {
        $application->primaryApplicant()->update([
            'middle_name' => 'Test',
        ]);
    }

    $application->primaryBusiness()?->update([
        'business_legal_name' => null,
    ]);

    $application->group()->associate(Group::factory()->canOwnApplications()->withBrokerDetails()->create());
    $application->save();

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect(removeEnvironmentData($brokerageForCustomerDocument->data()))->clientName->toBe($expectedClientName);
})->with([
    'Consumer Individual' => [fn () => Application::factory()->consumerIndividual()->create(), 'Jane Test Smith'],
    'Consumer Joint' => [fn () => Application::factory()->consumerJoint()->create(), 'Jane Smith and John Smith'],
    'Consumer Individual NBS' => [fn () => Application::factory()->consumerIndividualNbs()->create(), 'Jane Test Smith'],
    'Commercial Company' => [fn () => test()->seedScenario(CompanyWithPrivateMotorVehicleSale::class), 'John Smiths Construction'],
    'Commercial Individual - Sole Trader' => [fn () => test()->seedScenario(SoleTraderWithDealerMotorVehicleSale::class), 'John Test Doe'],
]);

it('correctly sets client address', function (
    callable $createApplication,
    string $expectedClientAddress,
): void {
    $application = $createApplication()->refresh();

    $application->group()->associate(Group::factory()->canOwnApplications()->withBrokerDetails()->create());
    $application->save();

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect(removeEnvironmentData($brokerageForCustomerDocument->data()))->clientAddress->toBe($expectedClientAddress);
})->with([
    'Primary Applicant - Business' => [fn () => test()->seedScenario(CompanyWithPrivateMotorVehicleSale::class), '2/262 Marion Road, Netley, South Australia, 5037'],
    'Primary Applicant - Person' => [fn () => test()->seedScenario(SoleTraderWithDealerMotorVehicleSale::class), '1A/262 Marion Road, Netley, South Australia, 5000'],
]);

it('maps loan details', function (): void {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class);

    $application->group()->associate(Group::factory()->canOwnApplications()->withBrokerDetails()->create());
    $application->save();

    $application->loan->update([
        'actual_term_months' => 84,
        'actual_lender_reference' => 'ref#143',
        'actual_base_rate' => 1.43,
    ]);

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect(removeEnvironmentData($brokerageForCustomerDocument->data()))
        ->loanTerm->toBe('84 Months')
        ->lenderReference->toBe('ref#143')
        ->wholeSaleRate->toBe(1.43)
        ->amountFinanced->toBe(73450.0);
});

it('correctly maps finance type', function (): void {
    test()->travelTo('2024-10-08');
    Passport::actingAs($actor = test()->resolveActor('user'));

    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class);

    $application->owner()->associate($actor)->save();
    $application->group()->associate(Group::factory()->canOwnApplications()->withBrokerDetails()->create());
    $application->save();

    $application->loan->update([
        'product_type' => ProductType::ChattelMortgageSSA,
    ]);

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect(removeEnvironmentData($brokerageForCustomerDocument->data()))
        ->financeType->toBe('Chattel Mortgage / SSA');
});

it('maps group bank details', function (): void {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class);

    $application->group()->associate(Group::factory()->canOwnApplications()->create([
        'account_name' => 'Security Viancs Bank',
        'bsb_number' => '123456',
        'account_number' => '87654321',
    ]));
    $application->save();

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect(removeEnvironmentData($brokerageForCustomerDocument->data()))
        ->accountName->toBe('Security Viancs Bank')
        ->accountBsb->toBe('123456')
        ->accountNumber->toBe('87654321');
});

it('sets user input bank details when its not available in group', function (): void {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class);

    $application->group()->associate(Group::factory()->canOwnApplications()->withBrokerDetails()->create());
    $application->save();

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'USER INPUT OF THE TESTY TEST',
        accountBsb: '032999',
        accountNumber: '999994'
    );

    expect(removeEnvironmentData($brokerageForCustomerDocument->data()))
        ->accountName->toBe('USER INPUT OF THE TESTY TEST')
        ->accountBsb->toBe('032999')
        ->accountNumber->toBe('999994');
});

it('sets the business client name correctly', function (
    ?string $businessLegalName,
    ?string $registeredBusinessName,
    string $expected,
): void {
    $application = test()->seedScenario(CompanyWithPrivateMotorVehicleSale::class);
    $application->primaryBusiness()?->update([
        'business_legal_name' => $businessLegalName,
        'registered_business_name' => $registeredBusinessName,
    ]);

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect($brokerageForCustomerDocument->data())->clientName->toBe($expected);
})->with([
    'Legal entity name' => ['This is Entity Name', null, 'This is Entity Name'],
    'Business registered name' => [null, 'This is Registered Business', 'This is Registered Business'],
    'Has legal and registed names' => ['This is Entity Name', 'This is Registered Business', 'This is Entity Name'],
    'Both null' => [null, null, ''],
]);

it('sets dark logo path when its available in group settings', function (): void {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class);

    $application->group()->associate(Group::factory()->canOwnApplications()->withBrokerDetails()->withLargeDarkLogo('dark/path')->create());
    $application->save();

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make(12.34),
            ),
        ]),
        accountName: 'USER INPUT OF THE TESTY TEST',
        accountBsb: '032999',
        accountNumber: '999994'
    );

    expect($brokerageForCustomerDocument->data())
        ->logoPath->toContain('/storage/dark/path');
});

it('sets to default when logo theme its not available in group settings', function (): void {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class);

    $application->group()->associate(Group::factory()->canOwnApplications()->withBrokerDetails()->create());
    $application->save();

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: $application->loan->brokerage_inc_gst->amount,
            ),
        ]),
        accountName: 'USER INPUT OF THE TESTY TEST',
        accountBsb: '032999',
        accountNumber: '999994'
    );

    expect($brokerageForCustomerDocument->data())
        ->logoPath->toContain('/img/logos/lmgaf.png');
});

it('correctly computes total ex GST', function (
    BrokerageAndOriginationInvoiceType $invoiceType,
    float $priceIncGst,
    string $expectedTotalExGst,
    string $expectedTotalGst,
    string $expectedTotal,
): void {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class);

    $application->group()->associate(Group::factory()->canOwnApplications()->withBrokerDetails()->create());
    $application->save();

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: $invoiceType,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: Money::make($priceIncGst),
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect(removeEnvironmentData($brokerageForCustomerDocument->data()))
        ->invoiceTotals->totalExGst->toBe($expectedTotalExGst)
        ->invoiceTotals->totalGst->toBe($expectedTotalGst)
        ->invoiceTotals->total->toBe($expectedTotal);
})->with([
    'With decimal values 896.88' => [BrokerageAndOriginationInvoiceType::Brokerage, 896.88, '$815.35', '$81.53', '$896.88'],
    'Origination fee' => [BrokerageAndOriginationInvoiceType::Origination, 896.88, '$815.35', '$81.53', '$896.88'],
    'Rebate fee' => [BrokerageAndOriginationInvoiceType::Rebate, 896.88, '$815.35', '$81.53', '$896.88'],
    'With whole number 123' => [BrokerageAndOriginationInvoiceType::Brokerage, 123, '$111.82', '$11.18', '$123.00'],
    'With zero 0' => [BrokerageAndOriginationInvoiceType::Brokerage, 0, '$0.00', '$0.00', '$0.00'],
]);

it("calculates the loan brokerage excluding gst from the loan if the price equals to the loan's brokerage amount", function (): void {
    $application = $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class);

    $application->group()->associate(Group::factory()->canOwnApplications()->withBrokerDetails()->create());
    $application->save();

    $application->loan->forceFill([
        'product_type' => ProductType::PersonalLoan,
        'actual_required_loan_amount' => 30_211.5,
        'brokerage_method' => FinancialMethod::Percentage,
        'brokerage_gst_method' => GstMethod::ExGst,
        'brokerage_percentage' => 2.64,
        'actual_broker_commission_inc_gst' => 797.58,
    ])->save();

    $brokerageForCustomerDocument = new BrokerageAndOriginationFeeInvoice(
        application: $application,
        lenderSlug: LenderSlug::Westpac,
        invoiceTo: BrokerageAndOriginationInvoiceTarget::Customer,
        invoiceDate: Date::now(),
        invoiceReference: '#REF-123',
        invoiceItems: collect([
            new InvoiceItem(
                type: BrokerageAndOriginationInvoiceType::Brokerage,
                description: 'Brokerage Fee - Customer Invoice',
                priceIncGst: $application->loan->brokerage_inc_gst->amount,
            ),
        ]),
        accountName: 'TRUST OF THE TESTY TEST',
        accountBsb: '123 456',
        accountNumber: '1234 5678'
    );

    expect(removeEnvironmentData($brokerageForCustomerDocument->data()))
        ->invoiceTotals->totalExGst->toBe(new Money(725.08)->toDollars())
        ->invoiceTotals->totalGst->toBe(new Money(72.5)->toDollars())
        ->invoiceTotals->total->toBe(new Money(797.58)->toDollars());
});

function removeEnvironmentData(array $data)
{
    unset($data['logoPath']);

    return $data;
}
