<?php

declare(strict_types=1);

use App\Enums\CreditScoreType;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Enums\ConsentAndReport;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\Gender;
use App\Equifax\Enums\InterfaceScoreCard;
use App\Equifax\Enums\Product;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use App\Equifax\SaloonRequests\EquifaxApplyRequest;
use App\Equifax\SaloonRequests\PreviousEnquiryRequest;
use App\Features\ApplicationInsights;
use App\Insights\Data\AccountInsight;
use App\Insights\Data\AddressInsight;
use App\Insights\Data\CreditScoreInsight;
use App\Insights\Data\DriversLicenceInsight;
use App\Insights\Data\EmploymentInsight;
use App\Insights\Enums\CurrentPrevious;
use App\Insights\Enums\InsightType;
use App\Jobs\SubmitEquifaxApply;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Insight;
use App\Nodifi\Enum\Kinds\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Date;
use Saloon\Http\Faking\MockResponse;

use Saloon\Laravel\Facades\Saloon;
use Tests\Concerns\AssertsInsightPublishers;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class, AssertsInsightPublishers::class)
    ->group('Equifax', 'Equifax-Apply');

beforeEach(function () {
    $this->user = $this->resolveActor('group_app_manager');
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => true,
        ],
    ]);
});

it('authenticates the endpoint', function () {
    postJson(route('api.v2.equifax-reports.apply'))->assertUnauthorized();
});

it('authorises the endpoint', function () {
    $this->user->defaultGroup->update([
        'settings' => [
            'canUseEquifax' => false,
        ],
    ]);

    $request = new FakeEquifaxApplyRequest([
        'user' => $this->user,
    ]);

    postJson(route('api.v2.equifax-reports.apply'), $request->all(),
        $this->authenticateAs($this->user)
    )->assertForbidden();
});

it('returns equifax apply record correctly', function () {
    Date::setTestNow('2024-03-27 03:00:48');
    Bus::fake(SubmitEquifaxApply::class);

    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response'),
    ]);

    $request = new FakeEquifaxApplyRequest([
        'user' => $this->user,
    ]);

    $response = postJson(route('api.v2.equifax-reports.apply'), $request->all(),
        $this->authenticateAs($this->user)
    )->assertCreated();

    expect(Arr::except(
        $body = $response->json(), ['id']
    ))
        ->toMatchSnapshot()
        ->and($body)
        ->id->toBe($body['id'])
        ->reportType->toBe(ReportType::Apply->value)
        ->status->toBe(Status::Pending->value)
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull();

    Bus::assertDispatched(function (SubmitEquifaxApply $job) use ($body) {
        return $job->report->id === $body['id']
            && $job->report->user_id === '5';
    });
});

it('stores the returned equifax apply response', function () {
    Date::setTestNow('2024-03-01 03:00:48');

    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response'),
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/submit-previous-enquiry-response'),
    ]);

    $request = new FakeEquifaxApplyRequest();

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::Apply,
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
        'form_request' => $request->all(),
    ]);

    SubmitEquifaxApply::dispatch($report);

    expect(EquifaxReport::firstWhere([
        'user_id' => $this->user->id,
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::Apply,
        'status' => Status::Complete,
    ]))
        ->request->not->toBeNull()
        ->response->not->toBeNull();
});

it('handles unsupported scorecard error', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-not-supported'),
    ]);

    $request = new FakeEquifaxApplyRequest([
        'familyName' => 'Orlando',
        'firstGivenName' => 'Ruth',
        'otherGivenName' => 'Grace',
        'consentAndReport' => [
            ConsentAndReport::ConsumerCommercial->value,
        ],
        'scorecardId' => [
            InterfaceScoreCard::OneScore->value,
            InterfaceScoreCard::Negative->value,
            InterfaceScoreCard::Veda->value,
        ],
        'operatorId' => '1',
        'operatorName' => 'testing.admin',
        'clientReference' => '123',
        'driversLicenceNumber' => 'DL8518',
        'dateOfBirth' => '1987-05-04',
        'gender' => Gender::Female->value,
        'previousAddress' => null,
    ]);

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::Apply,
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
        'form_request' => $request->all(),
    ]);

    SubmitEquifaxApply::dispatch($report);

    expect(EquifaxReport::firstWhere([
        'user_id' => $this->user->id,
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::Apply,
        'status' => Status::Failed,
        'equifax_id' => '240326-FA8C4-BE851',
    ]))
        ->request->not->toBeNull()
        ->response->not->toBeNull();
});

it('returns request fields correctly', function () {
    Date::setTestNow('2024-03-27 03:00:48');
    Bus::fake(SubmitEquifaxApply::class);

    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response'),
    ]);

    $request = new FakeEquifaxApplyRequest([
        'user' => $this->user,
        'otherGivenName' => 'Doe',
        'dateOfBirth' => '1970-01-26',
        'employerName' => 'Company HR',
        'driversLicenceNumber' => '123ABC',
    ]);

    $response = postJson(route('api.v2.equifax-reports.apply'), $request->all(),
        $this->authenticateAs($this->user)
    )->assertCreated();

    expect(Arr::except(
        $body = $response->json(), ['id']
    ))
        ->toMatchSnapshot()
        ->and($body)
        ->id->toBe($body['id'])
        ->formRequest->toBeArray()
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull()
        ->description->toBe('Anne Hunt - 12 4 Hunstman CTR, Pyrmont, NSW, AU, 2011');

    $equifaxRecord = EquifaxReport::find($body['id']);

    expect($equifaxRecord)
        ->price->toEqual(Product::EquifaxApply->price())
        ->and($equifaxRecord->form_request)
        ->otherGivenName->toBe('Doe')
        ->driversLicenceNumber->toBe('123ABC')
        ->dateOfBirth->toBe('1970-01-26')
        ->employerName->toBe('Company HR')
        ->consentAndReport->toBeArray()
        ->scorecardId->toBeArray()
        ->currentAddress->toBeArray()
        ->previousAddress->toBeArray()
        ->previousAddress->unitNumber->toBe('1');

    Bus::assertDispatched(function (SubmitEquifaxApply $job) use ($body) {
        return $job->report->id === $body['id']
            && $job->report->user_id === '5';
    });
});

it('can submit a commercial consumer apply to Equifax', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/commercial-consumer-apply-response'),
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/commercial-consumer-previous-enquiry-response'),
    ]);

    $request = new FakeEquifaxApplyRequest([
        'permissionType' => PermissionType::Commercial->value,
        'consentAndReport' => [
            ConsentAndReport::Default->value,
        ],
    ]);

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::CommercialApply,
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
        'form_request' => $request->all(),
    ]);

    SubmitEquifaxApply::dispatch($report);

    expect($report->refresh())
        ->request->not->toBeNull()
        ->equifax_id->toBe('240409-0DA6B-45DBA')
        ->status->toBe(Status::Complete)
        ->pdf_path->toBe('equifax/apply/240409-0DA6B-45DBA.pdf')
        ->response->not->toBeNull();
});

it('throws error if required fields are missing and report method is personal details', function () {
    Bus::fake(SubmitEquifaxApply::class);

    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response'),
    ]);

    $request = new EquifaxApplyFormRequest([
        'consentAndReport' => [
            ConsentAndReport::ConsumerCommercial->value,
        ],
        'scorecardId' => [
            InterfaceScoreCard::OneScore->value,
            InterfaceScoreCard::Negative->value,
            InterfaceScoreCard::Veda->value,
        ],
        'permissionType' => PermissionType::Consumer->value,
        'reportMethod' => ReportMethod::PersonalDetails->value,
    ]);

    $response = postJson(route('api.v2.equifax-reports.apply'), $request->all(),
        $this->authenticateAs($this->user)
    )->assertUnprocessable();

    expect(array_keys($response->json('errors')))->toMatchArray([
        'familyName',
        'firstGivenName',
        'currentAddress',
        'currentAddress.streetName',
        'currentAddress.state',
        'currentAddress.type',
        'gender',
        'dateOfBirth',
        'accountTypeCode',
    ]);

    Bus::assertNotDispatched(SubmitEquifaxApply::class);
});

it('requires file number if report method is file number', function () {
    Bus::fake(SubmitEquifaxApply::class);

    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response'),
    ]);

    $request = new EquifaxApplyFormRequest([
        'consentAndReport' => [
            ConsentAndReport::ConsumerCommercial->value,
        ],
        'scorecardId' => [
            InterfaceScoreCard::OneScore->value,
            InterfaceScoreCard::Negative->value,
            InterfaceScoreCard::Veda->value,
        ],
        'reportMethod' => ReportMethod::FileNumber->value,
        'permissionType' => PermissionType::Consumer->value,
    ]);

    postJson(route('api.v2.equifax-reports.apply'), $request->all(),
        $this->authenticateAs($this->user)
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'fileNumber',
        ]);

    Bus::assertNotDispatched(SubmitEquifaxApply::class);
});

it('can submit to equifax apply if report method is file number', function () {
    Bus::fake(SubmitEquifaxApply::class);

    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply-response-with-file'),
    ]);

    $request = new EquifaxApplyFormRequest([
        'consentAndReport' => [
            ConsentAndReport::Default->value,
            ConsentAndReport::ConsumerCommercial->value,
        ],
        'scorecardId' => [
            InterfaceScoreCard::Comprehensive->value,
        ],
        'reportMethod' => ReportMethod::FileNumber->value,
        'accountTypeCode' => ConsumerAccountTypeCode::BuyNowPayLaterFacility->value,
        'enquiryAmount' => 1500,
        'fileNumber' => '203220818',
        'permissionType' => PermissionType::Consumer->value,
    ]);

    $response = postJson(route('api.v2.equifax-reports.apply'), $request->all(),
        $this->authenticateAs($this->user)
    )->assertCreated();

    expect($body = $response->json())
        ->id->toBe($body['id'])
        ->reportType->toBe(ReportType::Apply->value)
        ->status->toBe(Status::Pending->value)
        ->success->toBeNull()
        ->failure->toBeNull()
        ->equifaxId->toBeNull();

    Bus::assertDispatched(function (SubmitEquifaxApply $job) use ($body) {
        return $job->report->id === $body['id']
            && $job->report->user_id === '5';
    });
});

it('can submit a commercial apply using a file number', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/commercial-file-number-apply-response'),
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/commercial-file-number-previous-enquiry-response'),
    ]);

    $request = new EquifaxApplyFormRequest([
        'fileNumber' => '203220818',
        'scorecardId' => [
            InterfaceScoreCard::Comprehensive->value,
        ],
        'consentAndReport' => [
            ConsentAndReport::Default->value,
        ],
        'accountTypeCode' => CommercialAccountTypeCode::BillOfSale->value,
        'enquiryAmount' => 1500,
        'permissionType' => PermissionType::Commercial->value,
    ]);

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::CommercialApply,
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
        'form_request' => $request->all(),
    ]);

    SubmitEquifaxApply::dispatch($report);

    expect($report->refresh())
        ->request->not->toBeNull()
        ->equifax_id->toBe('240506-B541D-F359A')
        ->status->toBe(Status::Complete)
        ->pdf_path->toBe('equifax/apply/240506-B541D-F359A.pdf')
        ->response->not->toBeNull();
});

it('validates drivers license number', function () {
    Bus::fake(SubmitEquifaxApply::class);

    $request = new FakeEquifaxApplyRequest([
        'driversLicenceNumber' => '758811G000',
    ]);

    postJson(route('api.v2.equifax-reports.apply'), $request->all(),
        $this->authenticateAs($this->user)
    )->assertUnprocessable()
        ->assertJsonValidationErrors('driversLicenceNumber');

    Bus::assertNotDispatched(SubmitEquifaxApply::class);
});

it('will return a complete report when the details provided have no associated file', function () {
    Saloon::fake([
        EquifaxApplyRequest::class => MockResponse::fixture('equifax/commercial-apply-not-found-response'),
        PreviousEnquiryRequest::class => MockResponse::fixture('equifax/commercial-consumer-previous-enquiry-response'),
    ]);

    $request = new EquifaxApplyFormRequest([
        'fileNumber' => '203220818',
        'scorecardId' => [
            InterfaceScoreCard::Comprehensive->value,
        ],
        'consentAndReport' => [
            ConsentAndReport::Default->value,
        ],
        'accountTypeCode' => CommercialAccountTypeCode::BillOfSale->value,
        'enquiryAmount' => 1500,
        'permissionType' => PermissionType::Commercial->value,
    ]);

    $report = $this->user->equifaxReports()->create([
        'group_id' => $this->user->default_group_id,
        'report_type' => ReportType::CommercialApply,
        'status' => Status::Pending,
        'request' => null,
        'response' => null,
        'form_request' => $request->all(),
    ]);

    SubmitEquifaxApply::dispatch($report);

    expect($report->refresh())
        ->request->not->toBeNull()
        ->equifax_id->toBe('240224-69E4F-C8248')
        ->status->toBe(Status::Complete)
        ->pdf_path->toBe('equifax/apply/240224-69E4F-C8248.pdf')
        ->response->not->toBeNull();
});

describe('insights', function () {
    beforeEach(function () {
        Feature::for($this->user)->activate(ApplicationInsights::class);

        Saloon::fake([
            EquifaxApplyRequest::class => MockResponse::fixture('equifax/apply/200055420'),
            PreviousEnquiryRequest::class => MockResponse::fixture('equifax/commercial-consumer-previous-enquiry-response'),
        ]);

        $this->application = App\Models\Application\Application::factory()
            ->owned($this->user)
            ->consumerJoint()
            ->withPrimaryIndividualApplicant()
            ->create();

        $this->primaryApplicant = $this->application->getPrimaryPerson();

        $formRequest = new EquifaxApplyFormRequest([
            'familyName' => 'JOHNSTON',
            'firstGivenName' => 'SAMUEL',
            'otherGivenName' => 'JOHN',
            'currentAddress' => [
                'streetNumber' => '145',
                'streetName' => 'ANN',
                'streetType' => 'ST',
                'suburb' => 'BRISBANE CITY',
                'postcode' => '4000',
                'state' => 'QLD',
            ],
            'gender' => Gender::Male->value,
            'dateOfBirth' => '1966-04-06',
            'reportMethod' => ReportMethod::PersonalDetails->value,
            'permissionType' => PermissionType::ConsumerCommercial->value,
            'scorecardId' => [
                InterfaceScoreCard::Comprehensive->value,
                InterfaceScoreCard::OneScore->value,
            ],
            'consentAndReport' => [
                ConsentAndReport::ConsumerCommercial->value,
            ],
            'enquiryAmount' => 1_500_000,
            'accountTypeCode' => CommercialAccountTypeCode::RealEstateMortgage->value,
        ]);

        $this->report = $this->application->equifaxReports()->save(
            EquifaxReport::factory()
                ->create([
                    'user_id' => $this->user->id,
                    'group_id' => $this->user->default_group_id,
                    'equifax_id' => null,
                    'report_type' => ReportType::CommercialApply,
                    'description' => null,
                    'request' => null,
                    'response' => null,
                    'form_request' => $formRequest->all(),
                ])
        );

        $this->primaryApplicant->equifaxReports()->attach($this->report);
    });

    it('will create address insights after an equifax apply report has been completed', function () {
        expect($this->application->insights)->toBeEmpty();

        SubmitEquifaxApply::dispatch($this->report);

        expect($this->application->refresh()->insights()->type(InsightType::Address)->get())
            ->toHaveCount(3)
            ->and($this->primaryApplicant->insights()->type(InsightType::Address)->get())
            ->toHaveCount(3)
            ->sequence(
                $this->assertAddressInsight(new AddressInsight(
                    streetNumber: '145',
                    streetName: 'ANN',
                    streetType: 'ST',
                    suburb: 'BRISBANE CITY',
                    state: State::queensland(),
                    postcode: '4000',
                    countryCode: 'AUS',
                    type: CurrentPrevious::Current,
                    firstReportedAt: Date::createFromDate(2019, 3, 2),
                    lastReportedAt: Date::createFromDate(2024, 7, 18)
                )),
                $this->assertAddressInsight(new AddressInsight(
                    unitNumber: '5',
                    streetNumber: '20',
                    streetName: 'PACIFIC',
                    streetType: 'ST',
                    suburb: 'BRONTE',
                    state: State::newSouthWales(),
                    postcode: '2024',
                    countryCode: 'AUS',
                    type: CurrentPrevious::Previous,
                    firstReportedAt: Date::createFromDate(2018, 8, 24),
                    lastReportedAt: Date::createFromDate(2019, 3, 8)
                )),
                $this->assertAddressInsight(new AddressInsight(
                    streetNumber: '74',
                    streetName: 'SUN',
                    streetType: 'AVE',
                    suburb: 'BRISBANE',
                    state: State::queensland(),
                    postcode: '7455',
                    countryCode: 'AUS',
                    type: CurrentPrevious::Previous,
                    firstReportedAt: Date::createFromDate(2018, 8, 23),
                    lastReportedAt: Date::createFromDate(2018, 8, 23)
                ))
            );
    });

    it('will create drivers licence insights after an equifax apply report has been completed', function () {
        expect($this->application->insights)->toBeEmpty();

        SubmitEquifaxApply::dispatch($this->report);

        expect($this->application->refresh()->insights()->type(InsightType::DriversLicence)->get())
            ->toHaveCount(1)
            ->and($this->primaryApplicant->insights()->type(InsightType::DriversLicence)->get())
            ->toHaveCount(1)
            ->sequence(
                $this->assertDriversLicenceInsight(new DriversLicenceInsight(
                    number: 'DL8723636',
                    firstReportedAt: Date::createFromDate(2018, 9, 8),
                    lastReportedAt: Date::createFromDate(2024, 7, 18)
                )),
            );
    });

    it('will create account insights after an equifax apply report has been completed', function () {
        expect($this->application->insights)->toBeEmpty();

        SubmitEquifaxApply::dispatch($this->report);

        expect($this->application->refresh()->insights()->type(InsightType::Account)->get())
            ->toHaveCount(7)
            ->and($this->primaryApplicant->insights()->type(InsightType::Account)->get())
            ->toHaveCount(7)
            ->sequence(
                $this->assertAccountInsight(new AccountInsight(
                    liability: Liability::carLoan(),
                    financialInstitution: FinancialInstitution::other(),
                    otherFinancialInstitution: 'AUTO FINANCE COMPANY',
                    amount: Money::make(5_000.00),
                )),
                $this->assertAccountInsight(new AccountInsight(
                    liability: Liability::loanRealEstate(),
                    financialInstitution: FinancialInstitution::other(),
                    otherFinancialInstitution: 'LARGE BANK',
                    amount: Money::make(1_500_000.00),
                )),
                $this->assertAccountInsight(new AccountInsight(
                    liability: Liability::unsecuredPersonalLoan(),
                    financialInstitution: FinancialInstitution::other(),
                    otherFinancialInstitution: 'LARGE BANK',
                    amount: Money::make(16_000.00),
                )),
                $this->assertAccountInsight(new AccountInsight(
                    liability: Liability::unsecuredPersonalLoan(),
                    financialInstitution: FinancialInstitution::other(),
                    otherFinancialInstitution: 'LARGE BANK',
                    amount: Money::make(6_000.00),
                )),
                $this->assertAccountInsight(new AccountInsight(
                    liability: Liability::creditCard(),
                    financialInstitution: FinancialInstitution::other(),
                    otherFinancialInstitution: 'INTERNATIONAL REGIONAL BANK',
                    amount: Money::make(10_000.00),
                )),
                $this->assertAccountInsight(new AccountInsight(
                    liability: null,
                    financialInstitution: FinancialInstitution::other(),
                    otherFinancialInstitution: 'TELCO PROVIDER',
                    amount: Money::make(0.00),
                )),
                $this->assertAccountInsight(new AccountInsight(
                    liability: null,
                    financialInstitution: FinancialInstitution::other(),
                    otherFinancialInstitution: 'INTERNATIONAL REGIONAL BANK',
                    amount: null,
                )),
            );
    });

    it('will create employment insights after an equifax apply report has been completed', function () {
        expect($this->application->insights)->toBeEmpty();

        SubmitEquifaxApply::dispatch($this->report);

        expect($this->application->refresh()->insights()->type(InsightType::Employment)->get())
            ->toHaveCount(1)
            ->and($this->primaryApplicant->insights()->type(InsightType::Employment)->get())
            ->toHaveCount(1)
            ->sequence(
                $this->assertEmploymentInsight(new EmploymentInsight(
                    name: 'TEST EMPLOYER NAME',
                    status: CurrentPrevious::Current,
                    firstReportedAt: Date::createFromDate(2020, 9, 14),
                    lastReportedAt: Date::createFromDate(2020, 9, 14),
                ))
            );
    });

    it('will create credit score insights after an equifax apply report has been completed', function () {
        expect($this->application->insights)->toBeEmpty();

        SubmitEquifaxApply::dispatch($this->report);

        $creditScoreInsights = $this
            ->application
            ->refresh()
            ->insights()
            ->type(InsightType::CreditScore)
            ->get();

        expect($creditScoreInsights)
            ->toHaveCount(2)
            ->and($creditScoreInsights->get(0))
            ->is_applied->toBeTrue()
            ->expect($this->assertCreditScoreInsight(new CreditScoreInsight(
                type: CreditScoreType::Comprehensive,
                score: 657,
            )))
            ->and($creditScoreInsights->get(1))
            ->is_applied->toBeTrue()
            ->expect($this->assertCreditScoreInsight(new CreditScoreInsight(
                type: CreditScoreType::One,
                score: 720,
            )))
            ->and($this->primaryApplicant->insights()->type(InsightType::CreditScore)->get())
            ->toHaveCount(2)
            ->sequence(
                $this->assertCreditScoreInsight(new CreditScoreInsight(
                    type: CreditScoreType::Comprehensive,
                    score: 657,
                )),
                $this->assertCreditScoreInsight(new CreditScoreInsight(
                    type: CreditScoreType::One,
                    score: 720,
                ))
            );
    });

    it('will apply credit score insights after an equifax apply report has been completed', function () {
        expect($this->application->insights)->toBeEmpty();

        SubmitEquifaxApply::dispatch($this->report);

        expect($this->primaryApplicant->refresh()->one_score)->toBe(720);
    });

    it('creates insights for specific entities', function () {
        // Create some insights for the secondary applicant
        $this->application->secondaryPerson()->insights()->saveMany([
            Insight::factory()
                ->onApplication($this->application)
                ->fromEquifax()
                ->asDriversLicence(new DriversLicenceInsight(
                    number: 'FAKEDRIVERSLICENCE',
                    state: State::queensland(),
                ))->make(),
        ]);

        SubmitEquifaxApply::dispatch($this->report);

        expect($this->application->refresh()->insights()->type(InsightType::DriversLicence)->get())
            ->toHaveCount(2)
            ->and($this->primaryApplicant->insights()->type(InsightType::DriversLicence)->get())
            ->toHaveCount(1)
            ->sequence(
                $this->assertDriversLicenceInsight(new DriversLicenceInsight(
                    number: 'DL8723636',
                    firstReportedAt: Date::createFromDate(2018, 9, 8),
                    lastReportedAt: Date::createFromDate(2024, 7, 18)
                )),
            )
            ->and($this->application->secondaryPerson()->insights()->type(InsightType::DriversLicence)->get())
            ->toHaveCount(1)
            ->sequence(
                $this->assertDriversLicenceInsight(new DriversLicenceInsight(
                    number: 'FAKEDRIVERSLICENCE',
                    state: State::queensland(),
                ))
            );
    });
});
