<?php

declare(strict_types=1);

use App\Crm\Deals\Enum\DealRole;
use App\Crm\Deals\Enum\KeyPartyRole;
use App\Crm\Deals\Enum\RelatedContactType;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Application\Person;
use App\Models\Application\ReferralHub;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Values\AustralianPhoneNumber;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('user');

    $this->broker->groups()->attach($brokerGroup);
    $this->broker->defaultGroup()->associate($brokerGroup);

    actingAs($this->broker);
});

it('returns a deal summary', function () {
    Date::setTestNow('2025-12-18');

    $referralHub = ReferralHub::factory()
        ->create();

    $application = Application::factory()
        ->withLoan()
        ->referred()
        ->won()
        ->create([
            'referred_to_id' => $referralHub->id,
            'submitted_to_lender_date' => Date::parse('2025-12-19'),
            'closed_date' => Date::parse('2025-12-21'),
            'settlement_date' => Date::parse('2025-12-25'),
            'actual_early_payout_date' => Date::parse('2029-05-31'),
        ]);

    $application->loan->forceFill([
        'estimated_settlement' => Date::parse('2025-12-25'),
        'actual_broker_fee' => 1_000.00,
        'actual_broker_commission_inc_gst' => 234.56,
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Plenti->value)->id,
        'finance_for_business_purposes' => YesNo::Yes->value,
        'product_type' => ProductType::ChattelMortgageSSA,
        'actual_payment_frequency' => Frequency::fortnightly(),
        'actual_term_payments' => 130,
        'balloon_method' => FinancialMethod::Percentage->value,
        'balloon_percentage' => 10,
        'actual_lender_reference' => 'Some Lender Reference',
    ])->save();

    $application->purchases()->createMany([
        [
            'kind_id' => Kinds\Purchase::motorVehicle(),
            'year_of_manufacture' => 2025,
            'make' => 'Ford',
            'model' => 'Ranger',
            'variant' => 'Raptor',
            'purchase_price' => 101_123,
            'cash_deposit' => 0,
            'trade_in_amount' => 32_584.23,
            'payout_amount' => 0,
            'vin' => 'SOMEVIN',
        ],
        [
            'kind_id' => Kinds\Purchase::caravan(),
            'year_of_manufacture' => 2025,
            'make' => 'Kings',
            'model' => 'Caravan',
            'variant' => null,
            'purchase_price' => 49_987.53,
            'cash_deposit' => 0,
            'trade_in_amount' => 0,
            'payout_amount' => 0,
            'vin' => 'ANOTHERVIN',
            'registration_number' => 'REGONUMBER',
        ],
    ]);

    // Create an organisation in the CRM
    $organisation = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->company()
        ->create();

    // Create a business applicant that is linked to the above organisation
    $businessApplicant = Business::factory()
        ->commercialCompany()
        ->create([
            'business_legal_name' => 'Applicant Company',
            'business_phone_number' => '1300000001',
            'organisation_id' => $organisation->id,
        ]);

    AddApplicationPart::make($application)
        ->add($businessApplicant)
        ->toLoan()
        ->asPrimaryApplicant()
        ->save();

    // Add some directors that are NOT linked to the CRM so these should show up in the Unlinked Applicants section.
    // These should also show up in the Involved Parties section.
    $director1 = Person::factory()
        ->create([
            'first_name' => 'Director',
            'middle_name' => null,
            'last_name' => 'One',
            'mobile_phone' => '0400000001',
            'email' => 'director.one@person.test',
        ]);

    $director2 = Person::factory()
        ->create([
            'first_name' => 'Director',
            'middle_name' => null,
            'last_name' => 'Two',
            'mobile_phone' => '0400000002',
            'email' => 'director.two@person.test',
        ]);

    AddApplicationPart::make($application)
        ->add($director1)
        ->to($businessApplicant)
        ->as(Kinds\Part::director())
        ->save();

    AddApplicationPart::make($application)
        ->add($director2)
        ->to($businessApplicant)
        ->as(Kinds\Part::director())
        ->save();

    // Now let's add a business that is a guarantor for the first
    $trustApplicant = Business::factory()
        ->trust()
        ->create([
            'business_legal_name' => 'Trust Company',
            'business_phone_number' => '1300000003',
            'abn_number' => '12345678910',
        ]);

    AddApplicationPart::make($application)
        ->add($trustApplicant)
        ->to($businessApplicant)
        ->as(Kinds\Part::guarantor())
        ->save();

    // Now we also want to add one of the directors as a trustee of the trust
    AddApplicationPart::make($application)
        ->add($director2)
        ->to($trustApplicant)
        ->as(Kinds\Part::trustee())
        ->save();

    $individualRelatedContact = Individual::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->create([
            'first_name' => 'Accountant',
            'middle_name' => null,
            'preferred_name' => null,
            'last_name' => 'One',
            'email' => 'accountant.one@individual.test',
            'phone' => AustralianPhoneNumber::make('0400000003'),
        ]);

    $organisationRelatedContact = Organisation::factory()
        ->ownedByBrokerGroup($this->broker->defaultGroup)
        ->company()
        ->create([
            'legal_name' => 'Supplier Organisation',
            'phone' => AustralianPhoneNumber::make('1300000002'),
            'abn' => '11111111111',
            'acn' => '111111111',
        ]);

    $relatedContact1 = RelatedContact::create([
        'application_id' => $application->id,
        'individual_id' => $individualRelatedContact->id,
        'roles' => collect([DealRole::Accountant, DealRole::FinancialPlanner]),
    ]);

    $relatedContact2 = RelatedContact::create([
        'application_id' => $application->id,
        'organisation_id' => $organisationRelatedContact->id,
        'roles' => collect([DealRole::Supplier]),
    ]);

    $application
        ->brokerNotes()
        ->create([
            'subject' => 'Test Note',
            'content' => 'Test Note Body',
            'created_by_id' => $this->broker->id,
        ]);

    getJson(
        uri: route('api.v2.deals.deal-summary', [
            'application' => $application->guid,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('balloon', fn (AssertableJson $json) => $json
                ->where('method', FinancialMethod::Percentage->value)
                ->has('amount', fn (AssertableJson $json) => $json
                    ->where('value', '11852.63')
                    ->where('currency', '$11,852.63')
                )
                ->where('percentage', 10)
            )
            ->where('balloonDueInDays', null)
            ->where('settlementDate', '2025-12-25')
            ->where('maturityDate', '2030-12-19')
            ->where('actualEarlyPayoutDate', '2029-05-31')
            ->where('createdDate', '2025-12-18')
            ->where('submittedDate', '2025-12-19')
            ->where('approvalDate', null)
            ->where('closedDate', '2025-12-21')
            ->has('totalCommission', fn (AssertableJson $json) => $json
                ->where('value', '1234.56')
                ->where('currency', '$1,234.56')
            )
            ->has('lender', fn (AssertableJson $json) => $json
                ->where('slug', LenderSlug::Plenti->value)
                ->etc()
            )
            ->where('lenderReference', 'Some Lender Reference')
            ->has('totalAmountFinanced', fn (AssertableJson $json) => $json
                ->where('value', '119526.30')
                ->where('currency', '$119,526.30')
            )
            ->has('regularRepayment', fn (AssertableJson $json) => $json
                ->where('value', '829.13')
                ->where('currency', '$829.13')
            )
            ->where('paymentTerm', 130)
            ->where('paymentTermInMonths', 60)
            ->where('paymentFrequency', Frequency::fortnightly()->value)
            ->has('purchasesSummary', fn (AssertableJson $json) => $json
                ->has(0, fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('description', '2025 Ford Ranger Raptor')
                    ->where('purchaseMetadata', [
                        'VIN' => 'SOMEVIN',
                    ])
                    ->has('purchasePrice', fn (AssertableJson $json) => $json
                        ->where('value', '101123.00')
                        ->where('currency', '$101,123.00')
                    )
                    ->has('depositTrade', fn (AssertableJson $json) => $json
                        ->where('value', '32584.23')
                        ->where('currency', '$32,584.23')
                    )
                    ->has('amountRequired', fn (AssertableJson $json) => $json
                        ->where('value', '68538.77')
                        ->where('currency', '$68,538.77')
                    )
                )
                ->has(1, fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('description', '2025 Kings Caravan')
                    ->where('purchaseMetadata', [
                        'VIN' => 'ANOTHERVIN',
                        'Registration Number' => 'REGONUMBER',
                    ])
                    ->has('purchasePrice', fn (AssertableJson $json) => $json
                        ->where('value', '49987.53')
                        ->where('currency', '$49,987.53')
                    )
                    ->has('depositTrade', fn (AssertableJson $json) => $json
                        ->where('value', '0.00')
                        ->where('currency', '$0.00')
                    )
                    ->has('amountRequired', fn (AssertableJson $json) => $json
                        ->where('value', '49987.53')
                        ->where('currency', '$49,987.53')
                    )
                )
            )
            ->has('totalPurchasePrice', fn (AssertableJson $json) => $json
                ->where('value', '151110.53')
                ->where('currency', '$151,110.53')
            )
            ->has('totalDepositTrade', fn (AssertableJson $json) => $json
                ->where('value', '32584.23')
                ->where('currency', '$32,584.23')
            )
            ->has('totalAmountRequired', fn (AssertableJson $json) => $json
                ->where('value', '118526.30')
                ->where('currency', '$118,526.30')
            )
            ->has('unlinkedApplicants', fn (AssertableJson $json) => $json
                ->has(0, fn (AssertableJson $json) => $json
                    ->where('applicantType', ApplicantType::person()->value)
                    ->has('id')
                    ->where('name', 'Director One')
                    ->where('phone', '0400000001')
                    ->where('email', 'director.one@person.test')
                )
                ->has(1, fn (AssertableJson $json) => $json
                    ->where('applicantType', ApplicantType::person()->value)
                    ->has('id')
                    ->where('name', 'Director Two')
                    ->where('phone', '0400000002')
                    ->where('email', 'director.two@person.test')
                )
                ->has(2, fn (AssertableJson $json) => $json
                    ->where('applicantType', ApplicantType::business()->value)
                    ->has('id')
                    ->where('name', 'Trust Company')
                    ->where('businessType', Kinds\Business::trust()->value)
                    ->where('abn', '12345678910')
                )
            )
            ->has('involvedParties', fn (AssertableJson $json) => $json
                ->has(0, fn (AssertableJson $json) => $json
                    ->where('partyType', ApplicantType::business()->value)
                    ->has('id')
                    ->has('individualId')
                    ->has('organisationId')
                    ->where('name', 'Applicant Company')
                    ->where('roles', [KeyPartyRole::Applicant->value])
                    ->where('purpose', null)
                    ->where('phone', '1300000001')
                    ->where('email', null)
                )
                ->has(1, fn (AssertableJson $json) => $json
                    ->where('partyType', ApplicantType::business()->value)
                    ->has('id')
                    ->has('individualId')
                    ->has('organisationId')
                    ->where('name', 'Trust Company')
                    ->where('roles', [KeyPartyRole::Guarantor->value])
                    ->where('purpose', null)
                    ->where('phone', '1300000003')
                    ->where('email', null)
                )
                ->has(2, fn (AssertableJson $json) => $json
                    ->where('partyType', ApplicantType::person()->value)
                    ->has('id')
                    ->has('individualId')
                    ->has('organisationId')
                    ->where('name', 'Director One')
                    ->where('roles', [KeyPartyRole::KeyIndividual->value])
                    ->where('purpose', null)
                    ->where('phone', '0400000001')
                    ->where('email', 'director.one@person.test')
                )
                ->has(3, fn (AssertableJson $json) => $json
                    ->where('partyType', ApplicantType::person()->value)
                    ->has('id')
                    ->has('individualId')
                    ->has('organisationId')
                    ->where('name', 'Director Two')
                    ->where('roles', [KeyPartyRole::KeyIndividual->value])
                    ->where('purpose', null)
                    ->where('phone', '0400000002')
                    ->where('email', 'director.two@person.test')
                )
            )
            ->has('relatedContacts', fn (AssertableJson $json) => $json
                ->has(0, fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('partyType', ApplicantType::person()->value)
                    ->where('name', 'Accountant One')
                    ->where('roles', [DealRole::Accountant->value, DealRole::FinancialPlanner->value])
                    ->where('phone', '0400000003')
                    ->where('email', 'accountant.one@individual.test')
                    ->has('relatedContact', fn (AssertableJson $json) => $json
                        ->where('id', $relatedContact1->id)
                        ->where('relatedContactId', $individualRelatedContact->id)
                        ->where('relatedContactType', RelatedContactType::Individual->value)
                        ->has('relatedContact', fn (AssertableJson $json) => $json
                            ->where('id', $individualRelatedContact->id)
                            ->where('name', 'Accountant One')
                            ->where('phone', '0400000003')
                            ->where('email', 'accountant.one@individual.test')
                            ->where('keyContactOf', [])
                        )
                        ->where('dealRoles', [DealRole::Accountant->value, DealRole::FinancialPlanner->value])
                    )
                )
                ->has(1, fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('partyType', ApplicantType::business()->value)
                    ->where('name', 'Supplier Organisation')
                    ->where('roles', [DealRole::Supplier->value])
                    ->where('phone', '1300000002')
                    ->where('email', null)
                    ->has('relatedContact', fn (AssertableJson $json) => $json
                        ->where('id', $relatedContact2->id)
                        ->where('relatedContactId', $organisationRelatedContact->id)
                        ->where('relatedContactType', RelatedContactType::Organisation->value)
                        ->has('relatedContact', fn (AssertableJson $json) => $json
                            ->where('id', $organisationRelatedContact->id)
                            ->where('name', 'Supplier Organisation')
                            ->where('type', Kinds\Business::company()->value)
                            ->where('abn', '11111111111')
                            ->where('acn', '111111111')
                        )
                        ->where('dealRoles', [DealRole::Supplier->value])
                    )
                )
            )
        );
});

it('calculates balloonDueInDays correctly', function (
    string $testNow,
    string $settlementDate,
    array $loanAttributes,
    ?int $expectedDays,
) {
    Date::setTestNow($testNow);

    $application = Application::factory()
        ->withLoan()
        ->won()
        ->create([
            'settlement_date' => Date::parse($settlementDate),
        ]);

    $application->loan->forceFill([
        'actual_payment_frequency' => Frequency::daily(),
        ...$loanAttributes,
    ])->save();

    getJson(route('api.v2.deals.deal-summary', ['application' => $application->guid]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('balloonDueInDays', $expectedDays)
            ->etc()
        );
})->with([
    'balloon amount is zero' => [
        'testNow' => '2025-06-01',
        'settlementDate' => '2025-06-01',
        'loanAttributes' => [
            'balloon_method' => FinancialMethod::Dollar->value,
            'actual_balloon' => 0,
            'actual_term_payments' => 14,
        ],
        'expectedDays' => null,
    ],
    'balloon percentage is zero' => [
        'testNow' => '2025-06-01',
        'settlementDate' => '2025-06-01',
        'loanAttributes' => [
            'balloon_method' => FinancialMethod::Percentage->value,
            'balloon_percentage' => 0,
            'actual_term_payments' => 14,
        ],
        'expectedDays' => null,
    ],
    'maturity date is in the past' => [
        'testNow' => '2025-06-15',
        'settlementDate' => '2025-05-01',
        'loanAttributes' => [
            'balloon_method' => FinancialMethod::Dollar->value,
            'actual_balloon' => 5000,
            'actual_term_payments' => 10,
        ],
        'expectedDays' => null,
    ],
    'maturity date is today (0 days)' => [
        'testNow' => '2025-06-01',
        'settlementDate' => '2025-06-01',
        'loanAttributes' => [
            'balloon_method' => FinancialMethod::Dollar->value,
            'actual_balloon' => 5000,
            'actual_term_payments' => 0,
        ],
        'expectedDays' => null,
    ],
    'maturity date is tomorrow (1 day)' => [
        'testNow' => '2025-06-01',
        'settlementDate' => '2025-06-01',
        'loanAttributes' => [
            'balloon_method' => FinancialMethod::Dollar->value,
            'actual_balloon' => 5000,
            'actual_term_payments' => 1,
        ],
        'expectedDays' => 1,
    ],
    'maturity date is 14 days away' => [
        'testNow' => '2025-06-01',
        'settlementDate' => '2025-06-01',
        'loanAttributes' => [
            'balloon_method' => FinancialMethod::Dollar->value,
            'actual_balloon' => 5000,
            'actual_term_payments' => 14,
        ],
        'expectedDays' => 14,
    ],
    'maturity date is 89 days away (just under threshold)' => [
        'testNow' => '2025-06-01',
        'settlementDate' => '2025-06-01',
        'loanAttributes' => [
            'balloon_method' => FinancialMethod::Dollar->value,
            'actual_balloon' => 5000,
            'actual_term_payments' => 89,
        ],
        'expectedDays' => 89,
    ],
    'maturity date is exactly 90 days away' => [
        'testNow' => '2025-06-01',
        'settlementDate' => '2025-06-01',
        'loanAttributes' => [
            'balloon_method' => FinancialMethod::Dollar->value,
            'actual_balloon' => 5000,
            'actual_term_payments' => 90,
        ],
        'expectedDays' => 90,
    ],
    'maturity date is more than 90 days away' => [
        'testNow' => '2025-06-01',
        'settlementDate' => '2025-06-01',
        'loanAttributes' => [
            'balloon_method' => FinancialMethod::Dollar->value,
            'actual_balloon' => 5000,
            'actual_term_payments' => 120,
        ],
        'expectedDays' => null,
    ],
]);

it('calculates purchase totals correctly', function (
    Closure $purchasesFactory,
    string $expectedTotalPurchasePrice,
    string $expectedTotalDepositTrade,
    string $expectedTotalAmountRequired,
) {
    $application = Application::factory()
        ->withLoan()
        ->won()
        ->create();

    $application->loan->forceFill([
        'actual_payment_frequency' => Frequency::monthly(),
    ])->save();

    $application->purchases()->createMany($purchasesFactory());

    getJson(route('api.v2.deals.deal-summary', ['application' => $application->guid]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('totalPurchasePrice', fn (AssertableJson $json) => $json
                ->where('value', $expectedTotalPurchasePrice)
                ->etc()
            )
            ->has('totalDepositTrade', fn (AssertableJson $json) => $json
                ->where('value', $expectedTotalDepositTrade)
                ->etc()
            )
            ->has('totalAmountRequired', fn (AssertableJson $json) => $json
                ->where('value', $expectedTotalAmountRequired)
                ->etc()
            )
            ->etc()
        );
})->with([
    'no purchases' => [
        fn () => [],
        '0.00',
        '0.00',
        '0.00',
    ],
    'single purchase with no deposit or trade-in' => [
        fn () => [
            [
                'kind_id' => Kinds\Purchase::motorVehicle(),
                'purchase_price' => 50_000,
                'cash_deposit' => 0,
                'trade_in_amount' => 0,
                'required_loan_amount' => 50_000,
            ],
        ],
        '50000.00',
        '0.00',
        '50000.00',
    ],
    'single purchase with cash deposit only' => [
        fn () => [
            [
                'kind_id' => Kinds\Purchase::motorVehicle(),
                'purchase_price' => 50_000,
                'cash_deposit' => 10_000,
                'trade_in_amount' => 0,
                'required_loan_amount' => 40_000,
            ],
        ],
        '50000.00',
        '10000.00',
        '40000.00',
    ],
    'single purchase with trade-in only' => [
        fn () => [
            [
                'kind_id' => Kinds\Purchase::motorVehicle(),
                'purchase_price' => 50_000,
                'cash_deposit' => 0,
                'trade_in_amount' => 15_000,
                'required_loan_amount' => 35_000,
            ],
        ],
        '50000.00',
        '15000.00',
        '35000.00',
    ],
    'single purchase with both deposit and trade-in' => [
        fn () => [
            [
                'kind_id' => Kinds\Purchase::motorVehicle(),
                'purchase_price' => 50_000,
                'cash_deposit' => 5_000,
                'trade_in_amount' => 10_000,
                'required_loan_amount' => 35_000,
            ],
        ],
        '50000.00',
        '15000.00',
        '35000.00',
    ],
    'multiple purchases' => [
        fn () => [
            [
                'kind_id' => Kinds\Purchase::motorVehicle(),
                'purchase_price' => 101_123.00,
                'cash_deposit' => 0,
                'trade_in_amount' => 32_584.23,
                'required_loan_amount' => 68_538.77,
            ],
            [
                'kind_id' => Kinds\Purchase::caravan(),
                'purchase_price' => 49_987.53,
                'cash_deposit' => 0,
                'trade_in_amount' => 0,
                'required_loan_amount' => 49_987.53,
            ],
        ],
        '151110.53',
        '32584.23',
        '118526.30',
    ],
    'multiple purchases with various deposits and trade-ins' => [
        fn () => [
            [
                'kind_id' => Kinds\Purchase::motorVehicle(),
                'purchase_price' => 75_000,
                'cash_deposit' => 5_000,
                'trade_in_amount' => 20_000,
                'required_loan_amount' => 50_000,
            ],
            [
                'kind_id' => Kinds\Purchase::caravan(),
                'purchase_price' => 30_000,
                'cash_deposit' => 3_000,
                'trade_in_amount' => 0,
                'required_loan_amount' => 27_000,
            ],
            [
                'kind_id' => Kinds\Purchase::boatTrailered(),
                'purchase_price' => 45_000,
                'cash_deposit' => 0,
                'trade_in_amount' => 10_000,
                'required_loan_amount' => 35_000,
            ],
        ],
        '150000.00',
        '38000.00',
        '112000.00',
    ],
]);
