<?php

declare(strict_types=1);

use App\Enums\Applications\NoIncomeReason;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Facades\Date;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->person = $this->application->people()->save(Person::factory()->make());
});

it('saves the individual income data', function () {
    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application->guid,
            'person' => $this->person->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::PAYGEmployment()->value,
            'situation' => IncomeSituation::current()->value,
            'individualIncome' => [
                'startDate' => '2018-03-30',
                'endDate' => '2020-01-01',
                'onProbation' => false,
                'employmentStatus' => EmploymentJobStatus::fullTime()->value,
                'jobTitle' => 'Software Engineer',
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->kind->toBe(Kinds\Income::PAYGEmployment()->value)
                ->situation->toBe(IncomeSituation::current()->value)
                ->individualIncome->startDate->toBe('2018-03-30')
                ->individualIncome->endDate->toBe('2020-01-01')
                ->individualIncome->onProbation->toBeFalse()
                ->individualIncome->employmentStatus->toBe(EmploymentJobStatus::fullTime()->value)
                ->individualIncome->jobTitle->toBe('Software Engineer');
        });

    expect(Income::first())
        ->people->toHaveCount(1)
        ->people->get(0)->id->toBe($this->person->id)
        ->kind_id->toBe(Kinds\Income::PAYGEmployment()->value)
        ->income_situation->toBe(IncomeSituation::current()->value)
        ->start_date->toEqual(Date::parse('2018-03-30'))
        ->end_date->toEqual(Date::parse('2020-01-01'))
        ->employment_on_probation->toBe(YesNo::No->value)
        ->employment_job_status->toBe(EmploymentJobStatus::fullTime()->value);
});

it('saves the income details data', function () {
    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $this->person->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::otherIncome()->value,
            'situation' => IncomeSituation::current()->value,
            'individualIncomeDetails' => [
                'incomeAmount' => '123.45',
                'incomePeriod' => Frequency::monthly()->value,
                'noIncomeReason' => NoIncomeReason::Travel->value,
                'additionalComments' => 'Lorem.',
                'otherBenefitDescription' => 'Ipsum.',
            ],
        ],
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->individualIncomeDetails->incomeAmount->value->toBe('123.45')
                ->individualIncomeDetails->incomePeriod->toBe(Frequency::monthly()->value)
                ->individualIncomeDetails->noIncomeReason->toBe(NoIncomeReason::Travel->value)
                ->individualIncomeDetails->additionalComments->toBe('Lorem.')
                ->individualIncomeDetails->otherBenefitDescription->toBe('Ipsum.');
        });
});

it('saves base salary data', function () {
    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $this->person->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::PAYGEmployment()->value,
            'situation' => IncomeSituation::current()->value,
            'individualIncomeBaseSalary' => [
                'netStandardPay' => '12345.67',
                'incomePeriod' => Frequency::monthly()->value,
                'grossAnnualIncome' => '40000.00',
                'netMonthlyAmount' => '12345.00',
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->individualIncomeBaseSalary->netStandardPay->value->toBe('12345.67')
                ->individualIncomeBaseSalary->incomePeriod->toBe(Frequency::monthly()->value)
                ->individualIncomeBaseSalary->grossAnnualIncome->value->toBe('40000.00')
                ->individualIncomeBaseSalary->netMonthlyAmount->value->toBe('12345.00');
        });
});

it('saves additional package data', function () {
    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $this->person->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::PAYGEmployment()->value,
            'situation' => IncomeSituation::current()->value,
            'individualIncomeAdditionalPackage' => [
                'overtimePay' => '111.11',
                'bonus' => '222.22',
                'commission' => '333.33',
                'workAllowance' => '444.44',
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->individualIncomeAdditionalPackage->overtimePay->value->toBe('111.11')
                ->individualIncomeAdditionalPackage->bonus->value->toBe('222.22')
                ->individualIncomeAdditionalPackage->commission->value->toBe('333.33')
                ->individualIncomeAdditionalPackage->workAllowance->value->toBe('444.44');
        });
});

it('saves the employer data', function () {
    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $this->person->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::PAYGEmployment()->value,
            'situation' => IncomeSituation::current()->value,
            'individualIncomeEmployerDetails' => [
                'employerName' => 'Super Duper Business',
                'abn' => '00000000000',
                'natureOfBusiness' => 'Office Supplies',
                'address' => [
                    'streetNumber' => '123',
                    'streetName' => 'Fake',
                    'streetType' => 'Street',
                    'suburb' => 'Adelaide',
                    'state' => State::southAustralia()->value,
                    'postcode' => '5000',
                ],
                'contactPerson' => [
                    'name' => 'John Barry',
                    'landline' => '08 8888 8888',
                    'directMobile' => '0400 000 000',
                ],
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->individualIncomeEmployerDetails->employerName->toBe('Super Duper Business')
                ->individualIncomeEmployerDetails->abn->toBe('00000000000')
                ->individualIncomeEmployerDetails->natureOfBusiness->toBe('Office Supplies')
                ->individualIncomeEmployerDetails->address->streetNumber->toBe('123')
                ->individualIncomeEmployerDetails->address->streetName->toBe('Fake')
                ->individualIncomeEmployerDetails->address->streetType->toBe('Street')
                ->individualIncomeEmployerDetails->address->suburb->toBe('Adelaide')
                ->individualIncomeEmployerDetails->address->state->toBe(State::southAustralia()->value)
                ->individualIncomeEmployerDetails->address->postcode->toBe('5000')
                ->individualIncomeEmployerDetails->contactPerson->name->toBe('John Barry')
                ->individualIncomeEmployerDetails->contactPerson->landline->toBe('08 8888 8888')
                ->individualIncomeEmployerDetails->contactPerson->directMobile->toBe('0400 000 000');
        });
});

it('saves the correct employer address', function () {
    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $this->person->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::PAYGEmployment()->value,
            'situation' => IncomeSituation::current()->value,
            'individualIncomeEmployerDetails' => [
                'employerName' => 'Super Duper Business',
                'abn' => '00000000000',
                'natureOfBusiness' => 'Office Supplies',
                'address' => [
                    'streetNumber' => '123',
                    'streetName' => 'Fake',
                    'streetType' => 'Street',
                    'suburb' => 'Adelaide',
                    'state' => State::southAustralia()->value,
                    'postcode' => '5000',
                ],
                'contactPerson' => [
                    'name' => 'John Barry',
                    'landline' => '08 8888 8888',
                    'directMobile' => '0400 000 000',
                ],
            ],
            'individualIncomeBusinessDetails' => [
                'businessName' => 'Happy Place Co',
                'natureOfBusiness' => 'foo',
                'abn' => '11111111111',
                'gstRegistered' => true,
                'gstDateRegistered' => '1996-01-01',
                'address' => [
                    'streetNumber' => '123',
                    'streetName' => 'NOT THIS ONE',
                    'streetType' => 'Street',
                    'suburb' => 'Adelaide',
                    'state' => State::southAustralia()->value,
                    'postcode' => '5000',
                ],
            ],
            'propertyAddress' => [
                'streetNumber' => '123',
                'streetName' => 'OR THIS ONE',
                'streetType' => 'Street',
                'suburb' => 'Adelaide',
                'state' => State::southAustralia()->value,
                'postcode' => '5000',
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->individualIncomeEmployerDetails->address->streetName->toBe('Fake');
        });
});

it('saves the business data', function () {
    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $this->person->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::selfEmployed()->value,
            'situation' => IncomeSituation::current()->value,
            'individualIncomeBusinessDetails' => [
                'businessName' => 'Happy Business',
                'natureOfBusiness' => 'Very happy.',
                'abn' => '11111111111',
                'gstRegistered' => true,
                'gstDateRegistered' => '1996-01-01',
                'address' => [
                    'streetNumber' => '123',
                    'streetName' => 'Fake',
                    'streetType' => 'Street',
                    'suburb' => 'Adelaide',
                    'state' => State::southAustralia()->value,
                    'postcode' => '5000',
                ],
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->individualIncomeBusinessDetails->businessName->toBe('Happy Business')
                ->individualIncomeBusinessDetails->natureOfBusiness->toBe('Very happy.')
                ->individualIncomeBusinessDetails->abn->toBe('11111111111')
                ->individualIncomeBusinessDetails->gstRegistered->toBeTrue()
                ->individualIncomeBusinessDetails->gstDateRegistered->toBe('1996-01-01')
                ->individualIncomeBusinessDetails->address->streetNumber->toBe('123')
                ->individualIncomeBusinessDetails->address->streetName->toBe('Fake')
                ->individualIncomeBusinessDetails->address->streetType->toBe('Street')
                ->individualIncomeBusinessDetails->address->suburb->toBe('Adelaide')
                ->individualIncomeBusinessDetails->address->state->toBe(State::southAustralia()->value)
                ->individualIncomeBusinessDetails->address->postcode->toBe('5000');
        });
});

it('saves the rental data', function () {
    $this->application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->person = $this->application->people->get(0);

    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $this->person->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::rentalIncome()->value,
            'situation' => IncomeSituation::current()->value,
            'propertyAddress' => [
                'streetNumber' => '123',
                'streetName' => 'Fake',
                'streetType' => 'Street',
                'suburb' => 'Adelaide',
                'state' => State::southAustralia()->value,
                'postcode' => '5000',
            ],
            'individualIncomeRentalAssetDetails' => [
                'assignedTo' => [
                    $this->application->people->get(0)->id,
                    $this->application->people->get(1)->id,
                ],
                'assetValue' => '666.66',
                'ownedOutright' => false,
                'liabilityDetails' => [
                    'kind' => (string) Kinds\Liability::mortgageInvestment(),
                    'amountOwing' => '333.33',
                    'amountFinanced' => '600.12',
                    'financialInstitution' => FinancialInstitution::AMP()->value,
                    'otherInstitution' => 'Some Bank',
                    'toBePaidOut' => true,
                    'paymentAmount' => '10.00',
                    'paymentFrequency' => Frequency::monthly()->value,
                ],
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->propertyAddress->streetNumber->toBe('123')
                ->propertyAddress->streetName->toBe('Fake')
                ->propertyAddress->streetType->toBe('Street')
                ->propertyAddress->suburb->toBe('Adelaide')
                ->propertyAddress->state->toBe(State::southAustralia()->value)
                ->propertyAddress->postcode->toBe('5000')
                ->individualIncomeRentalAssetDetails->assignedTo->toBe([
                    $this->application->people->get(0)->id,
                    $this->application->people->get(1)->id,
                ])
                ->individualIncomeRentalAssetDetails->assetValue->value->toBe('666.66')
                ->individualIncomeRentalAssetDetails->ownedOutright->toBeFalse()
                ->individualIncomeRentalAssetDetails->liabilityDetails->kind->toBe((string) Kinds\Liability::mortgageInvestment())
                ->individualIncomeRentalAssetDetails->liabilityDetails->amountOwing->value->toBe('333.33')
                ->individualIncomeRentalAssetDetails->liabilityDetails->amountFinanced->value->toBe('600.12')
                ->individualIncomeRentalAssetDetails->liabilityDetails->financialInstitution->toBe(FinancialInstitution::AMP()->value)
                ->individualIncomeRentalAssetDetails->liabilityDetails->otherInstitution->toBe('Some Bank')
                ->individualIncomeRentalAssetDetails->liabilityDetails->toBePaidOut->toBeTrue()
                ->individualIncomeRentalAssetDetails->liabilityDetails->paymentAmount->value->toBe('10.00')
                ->individualIncomeRentalAssetDetails->liabilityDetails->paymentFrequency->toBe(Frequency::monthly()->value);
        });
});

it('can be owned outright', function () {
    $this->application = Application::factory()->consumerJoint()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->person = $this->application->people->get(0);

    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $this->person->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::rentalIncome()->value,
            'situation' => IncomeSituation::current()->value,
            'individualIncomeRentalAssetDetails' => [
                'assignedTo' => [],
                'assetValue' => '666.66',
                'ownedOutright' => true,
                'liabilityDetails' => [
                    'kind' => null,
                    'amountOwing' => '333.33',
                    'amountFinanced' => '600.12',
                    'financialInstitution' => FinancialInstitution::AMP()->value,
                    'otherInstitution' => 'Some Bank',
                    'toBePaidOut' => true,
                    'paymentAmount' => '10.00',
                    'paymentFrequency' => Frequency::monthly()->value,
                ],
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->individualIncomeRentalAssetDetails->ownedOutright->toBeTrue()
                ->individualIncomeRentalAssetDetails->assignedTo->toBeEmpty();
        });
});

it('can split income', function () {
    $this->application->people()->delete();
    $this->application->people()->saveMany([
        $person1 = Person::factory()->applicant()->create(),
        $person2 = Person::factory()->nonPrimaryApplicant()->create(),
    ]);

    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $person1->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::rentalIncome()->value,
            'situation' => IncomeSituation::current()->value,
            'incomeSplit' => [
                'splitRentalIncome' => true,
                'primaryPerson' => [
                    'amount' => 300,
                    'percentage' => 30,
                ],
                'secondaryPerson' => [
                    'amount' => 700,
                    'percentage' => 70,
                ],
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->incomeSplit->splitRentalIncome->toBeTrue()
                ->incomeSplit->primaryPerson->percentage->toBe(30)
                ->incomeSplit->secondaryPerson->percentage->toBe(70);
        });

    expect(Income::first())
        ->people->toHaveCount(2)
        ->people->get(0)->id->toBe($person1->id)
        ->people->get(1)->id->toBe($person2->id);
});

it('only splits a rental income', function () {
    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $this->person->id,
        ]),
        data: [
            ...payload(),
            'kind' => Kinds\Income::selfEmployed()->value,
            'situation' => IncomeSituation::current()->value,
            'incomeSplit' => [
                'splitRentalIncome' => true,
                'primaryPerson' => [
                    'amount' => 300,
                    'percentage' => 30,
                ],
                'secondaryPerson' => [
                    'amount' => 700,
                    'percentage' => 70,
                ],
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) {
            expect($response->json())
                ->incomeSplit->splitRentalIncome->toBeFalse()
                ->incomeSplit->primaryPerson->percentage->toBe(100);
        });

    expect(Income::first())
        ->people->toHaveCount(1)
        ->people->get(0)->id->toBe($this->person->id);
});

it('validates for a full and present payload', function () {
    postJson(
        uri: route('api.v2.applications.forms.incomes.applicants.incomes.store', [
            'application' => $this->application,
            'person' => $this->person->id,
        ]),
        data: []
    )
        ->assertBadRequest()
        ->assertValidationFields(
            'kind',
            'situation',
            'individualIncome.startDate',
            'individualIncome.endDate',
            'individualIncome.onProbation',
            'individualIncome.employmentStatus',
            'individualIncome.jobTitle',
            'individualIncomeDetails.incomeAmount',
            'individualIncomeDetails.incomePeriod',
            'individualIncomeDetails.noIncomeReason',
            'individualIncomeDetails.additionalComments',
            'individualIncomeDetails.otherBenefitDescription',
            'individualIncomeBaseSalary.netStandardPay',
            'individualIncomeBaseSalary.incomePeriod',
            'individualIncomeBaseSalary.grossAnnualIncome',
            'individualIncomeBaseSalary.netMonthlyAmount',
            'individualIncomeAdditionalPackage.overtimePay',
            'individualIncomeAdditionalPackage.bonus',
            'individualIncomeAdditionalPackage.commission',
            'individualIncomeAdditionalPackage.workAllowance',
            'individualIncomeEmployerDetails.employerName',
            'individualIncomeEmployerDetails.abn',
            'individualIncomeEmployerDetails.natureOfBusiness',
            'individualIncomeEmployerDetails.address.streetNumber',
            'individualIncomeEmployerDetails.address.streetName',
            'individualIncomeEmployerDetails.address.streetType',
            'individualIncomeEmployerDetails.address.suburb',
            'individualIncomeEmployerDetails.address.state',
            'individualIncomeEmployerDetails.address.postcode',
            'individualIncomeBusinessDetails.businessName',
            'individualIncomeBusinessDetails.natureOfBusiness',
            'individualIncomeBusinessDetails.abn',
            'individualIncomeBusinessDetails.gstRegistered',
            'individualIncomeBusinessDetails.gstDateRegistered',
            'individualIncomeBusinessDetails.address.streetNumber',
            'individualIncomeBusinessDetails.address.streetName',
            'individualIncomeBusinessDetails.address.streetType',
            'individualIncomeBusinessDetails.address.suburb',
            'individualIncomeBusinessDetails.address.state',
            'individualIncomeBusinessDetails.address.postcode',
            'incomeSplit.splitRentalIncome',
            'incomeSplit.primaryPerson.percentage',
            'propertyAddress.streetNumber',
            'propertyAddress.streetName',
            'propertyAddress.streetType',
            'propertyAddress.suburb',
            'propertyAddress.state',
            'propertyAddress.postcode',
            'individualIncomeRentalAssetDetails.assignedTo',
            'individualIncomeRentalAssetDetails.assetValue',
            'individualIncomeRentalAssetDetails.ownedOutright',
            'individualIncomeRentalAssetDetails.liabilityDetails.kind',
            'individualIncomeRentalAssetDetails.liabilityDetails.amountOwing',
            'individualIncomeRentalAssetDetails.liabilityDetails.amountFinanced',
            'individualIncomeRentalAssetDetails.liabilityDetails.financialInstitution',
            'individualIncomeRentalAssetDetails.liabilityDetails.otherInstitution',
            'individualIncomeRentalAssetDetails.liabilityDetails.toBePaidOut',
            'individualIncomeRentalAssetDetails.liabilityDetails.paymentAmount',
            'individualIncomeRentalAssetDetails.liabilityDetails.paymentFrequency',
        );
});

function payload(): array
{
    return [
        'individualIncome' => [
            'startDate' => null,
            'endDate' => null,
            'onProbation' => null,
            'employmentStatus' => null,
            'jobTitle' => null,
        ],
        'individualIncomeDetails' => [
            'incomeAmount' => null,
            'incomePeriod' => null,
            'noIncomeReason' => null,
            'additionalComments' => null,
            'otherBenefitDescription' => null,
        ],
        'individualIncomeBaseSalary' => [
            'netStandardPay' => null,
            'incomePeriod' => null,
            'grossAnnualIncome' => null,
            'netMonthlyAmount' => null,
        ],
        'individualIncomeAdditionalPackage' => [
            'overtimePay' => null,
            'bonus' => null,
            'commission' => null,
            'workAllowance' => null,
        ],
        'individualIncomeEmployerDetails' => [
            'employerName' => null,
            'abn' => null,
            'natureOfBusiness' => null,
            'address' => [
                'streetNumber' => null,
                'streetName' => null,
                'streetType' => null,
                'suburb' => null,
                'state' => null,
                'postcode' => null,
            ],
            'contactPerson' => [
                'name' => null,
                'landline' => null,
                'directMobile' => null,
            ],
        ],
        'individualIncomeBusinessDetails' => [
            'businessName' => null,
            'natureOfBusiness' => null,
            'abn' => null,
            'gstRegistered' => null,
            'gstDateRegistered' => null,
            'address' => [
                'streetNumber' => null,
                'streetName' => null,
                'streetType' => null,
                'suburb' => null,
                'state' => null,
                'postcode' => null,
            ],
        ],
        'incomeSplit' => [
            'splitRentalIncome' => null,
            'primaryPerson' => [
                'amount' => null,
                'percentage' => null,
            ],
            'secondaryPerson' => [
                'amount' => null,
                'percentage' => null,
            ],
        ],
        'propertyAddress' => [
            'streetNumber' => null,
            'streetName' => null,
            'streetType' => null,
            'suburb' => null,
            'state' => null,
            'postcode' => null,
        ],
        'individualIncomeRentalAssetDetails' => [
            'assignedTo' => [],
            'assetValue' => null,
            'ownedOutright' => null,
            'liabilityDetails' => [
                'kind' => null,
                'amountOwing' => null,
                'amountFinanced' => null,
                'financialInstitution' => null,
                'otherInstitution' => null,
                'toBePaidOut' => null,
                'paymentAmount' => null,
                'paymentFrequency' => null,
            ],
        ],
    ];
}
