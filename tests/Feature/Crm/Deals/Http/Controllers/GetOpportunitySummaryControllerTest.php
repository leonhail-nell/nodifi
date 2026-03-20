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
use App\Nodifi\Enum\Values\ApplicationStatus;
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

it('returns an opportunity summary', function () {
    Date::setTestNow('2025-12-18');

    $referralHub = ReferralHub::factory()
        ->create();

    $htmlContent = '<p>This is <strong>bold</strong> text with <br> line breaks and <script>alert("xss")</script> malicious content</p>';

    $application = Application::factory()
        ->withLoan()
        ->referred()
        ->lost()
        ->create([
            'referred_to_id' => $referralHub->id,
            'submitted_to_lender_date' => Date::parse('2025-12-19'),
            'closed_date' => Date::parse('2025-12-21'),
            'settlement_docs_req' => $htmlContent,
            'approval_condition' => $htmlContent,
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
    ])->save();

    $application->purchases()->create([
        'year_of_manufacture' => 2025,
        'make' => 'Ford',
        'model' => 'Ranger',
        'variant' => 'Raptor',
        'purchase_price' => 101_123,
        'cash_deposit' => 0,
        'trade_in_amount' => 32_584.23,
        'payout_amount' => 0,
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
        uri: route('api.v2.deals.opportunity-summary', [
            'application' => $application->guid,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('status', ApplicationStatus::closedLost()->value)
            ->where('closedReason', null)
            ->where('productType', ProductType::ChattelMortgageSSA->value)
            ->where('estimatedSettlementDate', '2025-12-25')
            ->where('submittedDate', '2025-12-19')
            ->where('approvalDate', null)
            ->where('createdDate', '2025-12-18')
            ->where('closedDate', '2025-12-21')
            ->has('totalCommission', fn (AssertableJson $json) => $json
                ->where('value', '1234.56')
                ->where('currency', '$1,234.56')
            )
            ->has('lender', fn (AssertableJson $json) => $json
                ->where('slug', LenderSlug::Plenti->value)
                ->etc()
            )
            ->has('requiredAmount', fn (AssertableJson $json) => $json
                ->where('value', '68538.77')
                ->where('currency', '$68,538.77')
            )
            ->has('totalAmountFinanced', fn (AssertableJson $json) => $json
                ->where('value', '69538.77')
                ->where('currency', '$69,538.77')
            )
            ->has('regularRepayment', fn (AssertableJson $json) => $json
                ->where('value', '483.06')
                ->where('currency', '$483.06')
            )
            ->where('paymentTerm', 130)
            ->where('paymentTermInMonths', 60)
            ->where('paymentFrequency', Frequency::fortnightly()->value)
            ->has('balloon', fn (AssertableJson $json) => $json
                ->where('method', FinancialMethod::Percentage->value)
                ->has('amount', fn (AssertableJson $json) => $json
                    ->where('value', '6853.88')
                    ->where('currency', '$6,853.88')
                )
                ->where('percentage', 10)
            )
            ->has('latestNote', fn (AssertableJson $json) => $json
                ->where('heading', 'Test Note')
                ->where('body', 'Test Note Body')
                ->where('htmlBody', 'Test Note Body')
                ->where('author', 'testing.user')
                ->where('createdAt', '2025-12-18')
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
            ->where('approvalConditions', '<p>This is <strong>bold</strong> text with <br> line breaks and malicious content</p>')
            ->where('settlementConditions', '<p>This is <strong>bold</strong> text with <br> line breaks and malicious content</p>')
        );
});

it('excludes scratchpad notes from the latest note', function () {
    $application = Application::factory()
        ->withLoan()
        ->create();

    $application->brokerNotes()->create([
        'subject' => 'Scratchpad',
        'content' => 'Private scratchpad content',
        'is_scratchpad' => true,
        'created_by_id' => $this->broker->id,
    ]);

    getJson(
        uri: route('api.v2.deals.opportunity-summary', [
            'application' => $application->guid,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->where('latestNote', null)
            ->etc()
        );
});

it('returns the latest non-scratchpad note when a scratchpad exists', function () {
    $application = Application::factory()
        ->withLoan()
        ->create();

    $application->brokerNotes()->create([
        'subject' => 'Scratchpad',
        'content' => 'Private scratchpad content',
        'is_scratchpad' => true,
        'created_by_id' => $this->broker->id,
    ]);

    $application->brokerNotes()->create([
        'subject' => 'Visible Note',
        'content' => 'This should be returned',
        'is_scratchpad' => false,
        'created_by_id' => $this->broker->id,
    ]);

    getJson(
        uri: route('api.v2.deals.opportunity-summary', [
            'application' => $application->guid,
        ]),
    )
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('latestNote', fn (AssertableJson $json) => $json
                ->where('heading', 'Visible Note')
                ->where('body', 'This should be returned')
                ->etc()
            )
            ->etc()
        );
});
