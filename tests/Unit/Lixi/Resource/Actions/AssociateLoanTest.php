<?php

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Lixi\Actions\AssociateLoan;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Request;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InvokesActions::class,
)->group('Lixi', 'Lixi-Action');

describe(AssociateLoan::class, function () {
    it('associates a loan with an application', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $this->invokeAction(AssociateLoan::class, $traveler);

        expect($traveler->getApplication()->loan)->not->toBeNull();
    });

    it('handles individual applicant', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-2521440')));

        $this->invokeAction(AssociateLoan::class, $traveler);

        expect($traveler->getApplication()->loan)
            ->kind_id->toBe(Kinds\Loan::individual()->value)
            ->finance_for_business_purposes->toBe('No');
    });

    it('handles tick flick application to Sole Trader', function () {
        $hub = ReferralHub::factory()->create();

        $traveler = LixiTraveler::make()
            ->setApplication(
                Application::factory()->create()
            )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-8949-sole-trader')))
            ->setReferralHub($hub);

        $associateLoan = new AssociateLoan(Request::create('', 'POST', [
            'referralHubId' => $hub->id,
            'referralTypeId' => 1,
            'loans' => [
                'loanType' => ReferralHubLoanType::BusinessFunding->name,
            ],
        ]));
        $associateLoan($traveler, fn () => null);

        expect($traveler->getApplication()->loan)
            ->kind_id->toBe(Kinds\Loan::individual()->value)
            ->finance_for_business_purposes->toBe('Yes');
    });

    it('handles co-pilot application to Sole Trader', function () {
        $hub = ReferralHub::factory()->create();

        $traveler = LixiTraveler::make()
            ->setApplication(
                Application::factory()->create()
            )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/mycrm-8949-sole-trader')))
            ->setReferralHub($hub)
            ->setReferralType(Form::myCrmCoPilot());

        $associateLoan = new AssociateLoan(Request::create('', 'POST', [
            'referralHubId' => $hub->id,
            'referralTypeId' => 3,
        ]));
        $associateLoan($traveler, fn () => null);

        expect($traveler->getApplication()->loan)
            ->kind_id->toBe(Kinds\Loan::individual()->value)
            ->finance_for_business_purposes->toBe('Yes');

        $this->invokeAction(AssociateLoan::class, $traveler);
    });

    it('handles each of the loan types when submitting', function (?string $setLoanValue, string $businessPurposesYesNo, string $loanType) {
        $hub = ReferralHub::factory()->create();

        $package = $this->fixture('lixi/package/mycrm-8949-sole-trader');
        Arr::forget($package, 'Package.Content.Application.LoanDetails.0.@LoanType');

        $traveler = LixiTraveler::make()
            ->setApplication(
                Application::factory()->create()
            )->setLixiPackage(LixiPackage::make($package))
            ->setReferralHub($hub)
            ->setReferralType(Form::myCrmTickFlick());

        $this->invokeAction(AssociateLoan::class, $traveler, [
            'referralHubId' => $hub->id,
            'referralTypeId' => 1,
            'loans' => [
                'loanType' => $setLoanValue,
            ],
        ]);

        expect($traveler->getApplication()->loan)
            ->kind_id->toBe(Kinds\Loan::individual()->value)
            ->loan_type->toBe($loanType)
            ->finance_for_business_purposes->toBe($businessPurposesYesNo);

        $this->invokeAction(AssociateLoan::class, $traveler);
    })->with([
        'Commercial Asset' => ['CommercialAsset', 'Yes', 'Asset Finance'],
        'Consumer Asset' => ['ConsumerAsset', 'No', 'Asset Finance'],
        'Business Funding' => ['BusinessFunding', 'Yes',  'Unsecured'],
        'Personal Loan' => ['PersonalLoan', 'No', 'Unsecured'],
        'Novated Lease' => ['NovatedLease', 'No', 'Novated Lease'],
        'Handles Null' => [null, 'No', 'Asset Finance'],
    ]);

    it('correctly sets loan kind based on applicants', function (
        array $application,
        ReferralHubLoanType $loanType,
        string $loanKind,
    ) {
        $traveler = LixiTraveler::make()
            ->setApplication(
                Application::factory()->create()
            )->setLixiPackage(LixiPackage::make([
                'Package' => [
                    'Content' => [
                        'Application' => $application,
                    ],
                ],
            ]));

        $this->invokeAction(AssociateLoan::class, $traveler, [
            'loans' => [
                'loanType' => $loanType->name,
            ],
        ]);

        expect($traveler->getApplication()->loan)->kind_id->toBe($loanKind);
    })->with([
        'Trust Applicant' => [
            [
                'TrustApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        '@BusinessName' => 'Some kind of trust',
                    ],
                ],
            ],
            ReferralHubLoanType::CommercialAsset,
            fn () => Kinds\Loan::trust()->value,
        ],
        'Partnership' => [
            [
                'CompanyApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        '@BusinessName' => 'A Beautiful Partnership',
                        '@BusinessStructure' => 'Partnership',
                    ],
                ],
            ],
            ReferralHubLoanType::BusinessFunding,
            fn () => Kinds\Loan::partnership()->value,
        ],
        'Sole Trader' => [
            [
                'CompanyApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        '@BusinessName' => 'I Work For Myself',
                        '@BusinessStructure' => 'Sole Trader',
                    ],
                ],
            ],
            ReferralHubLoanType::CommercialAsset,
            fn () => Kinds\Loan::soleTrader()->value,
        ],
        'Company' => [
            [
                'CompanyApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        '@BusinessName' => 'Some Incorporated Company',
                        '@BusinessStructure' => 'Company',
                    ],
                ],
            ],
            ReferralHubLoanType::BusinessFunding,
            fn () => Kinds\Loan::company()->value,
        ],
        'Unstructured Company' => [
            [
                'CompanyApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        '@BusinessName' => 'Some Unstructured Company',
                    ],
                ],
            ],
            ReferralHubLoanType::CommercialAsset,
            fn () => Kinds\Loan::company()->value,
        ],
        'Individual' => [
            [
                'PersonApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        'PersonName' => [
                            '@FirstName' => 'Test',
                            '@Surname' => 'Applicant',
                        ],
                    ],
                ],
            ],
            ReferralHubLoanType::ConsumerAsset,
            fn () => Kinds\Loan::individual()->value,
        ],
        'Joint' => [
            [
                'PersonApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        'PersonName' => [
                            '@FirstName' => 'First',
                            '@Surname' => 'Applicant',
                        ],
                    ],
                    [
                        'PersonName' => [
                            '@FirstName' => 'Second',
                            '@Surname' => 'Applicant',
                        ],
                    ],
                ],
            ],
            ReferralHubLoanType::ConsumerAsset,
            fn () => Kinds\Loan::individual()->value,
        ],
    ]);

    it('correctly sets identifies the forBusinessPurposes flag for different applicant types', function (
        array $application,
        bool $isForBusinessPurposes,
    ) {
        $traveler = LixiTraveler::make()
            ->setApplication(
                Application::factory()->create()
            )->setLixiPackage(LixiPackage::make([
                'Package' => [
                    'Content' => [
                        'Application' => $application,
                    ],
                ],
            ]));

        $this->invokeAction(AssociateLoan::class, $traveler);

        expect($traveler->getApplication()->loan)->finance_for_business_purposes->toBe(YesNo::fromBooleanValue($isForBusinessPurposes)->value);
    })->with([
        'Trust Applicant' => [
            [
                'TrustApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        '@BusinessName' => 'Some kind of trust',
                    ],
                ],
            ],
            true,
        ],
        'Partnership' => [
            [
                'CompanyApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        '@BusinessName' => 'A Beautiful Partnership',
                        '@BusinessStructure' => 'Partnership',
                    ],
                ],
            ],
            true,
        ],
        'Sole Trader' => [
            [
                'CompanyApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        '@BusinessName' => 'I Work For Myself',
                        '@BusinessStructure' => 'Sole Trader',
                    ],
                ],
            ],
            true,
        ],
        'Company' => [
            [
                'CompanyApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        '@BusinessName' => 'Some Incorporated Company',
                        '@BusinessStructure' => 'Company',
                    ],
                ],
            ],
            true,
        ],
        'Unstructured Company' => [
            [
                'CompanyApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        '@BusinessName' => 'Some Unstructured Company',
                    ],
                ],
            ],
            true,
        ],
        'Individual' => [
            [
                'PersonApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        'PersonName' => [
                            '@FirstName' => 'Test',
                            '@Surname' => 'Applicant',
                        ],
                    ],
                ],
            ],
            false,
        ],
        'Joint' => [
            [
                'PersonApplicant' => [
                    [
                        '@ApplicantType' => 'Borrower',
                        'PersonName' => [
                            '@FirstName' => 'First',
                            '@Surname' => 'Applicant',
                        ],
                    ],
                    [
                        'PersonName' => [
                            '@FirstName' => 'Second',
                            '@Surname' => 'Applicant',
                        ],
                    ],
                ],
            ],
            false,
        ],
    ]);

    it('associates loan details with the loan when present in the payload', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-pkg-0b0f971b-fd49-4857-ade9-5e23ad620ecf')));

        $this->invokeAction(AssociateLoan::class, $traveler);

        expect($traveler->getApplication()->loan)
            ->requested_required_loan_amount->toBe(15_000.00)
            ->requested_term_months->toBe(48)
            ->finance_for_business_purposes->toBe('No')
            ->loan_type->toEqual(LoanType::unsecured());
    })->group('LoanOptions');

    it('associates balloon when present in the payload', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-app-cctj0xq1ofa')));

        $this->invokeAction(AssociateLoan::class, $traveler);

        expect($traveler->getApplication()->loan)
            ->requested_balloon->toBe(2_500.0);
    });

    it('associates personal loan reason when present', function () {
        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($this->fixture('lixi/package/loan-options-app-el0alvx306')));

        $this->invokeAction(AssociateLoan::class, $traveler);

        expect($traveler->getApplication()->loan)
            ->personal_loan_reason->toEqual(PersonalLoanReason::medicalExpenses())
            ->personal_loan_reason_other->toBeNull();
    });

    it('associates other personal loan reason when we cannot match', function () {
        $fixture = $this->fixture('lixi/package/loan-options-app-el0alvx306');

        Arr::set($fixture, 'Package.Content.Application.LoanDetails.0.LendingPurpose', [
            [
                '@SequenceNumber' => 1,
                '@Description' => 'Spaghetti',
                '@PurposeAmount' => 30_000,
            ],
        ]);

        $traveler = LixiTraveler::make()->setApplication(
            Application::factory()->create()
        )->setLixiPackage(LixiPackage::make($fixture));

        $this->invokeAction(AssociateLoan::class, $traveler);

        expect($traveler->getApplication()->loan)
            ->personal_loan_reason->toBe('Other')
            ->personal_loan_reason_other->toBe('Spaghetti');
    });
});
