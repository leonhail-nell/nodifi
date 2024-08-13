<?php

declare(strict_types=1);

use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

it('correctly maps to westpac', function (callable $nodifi, ?string $enum, ?UnitEnum $expected) {
    expect($enum::fromNodifi($nodifi()))->toBe($expected);
})->with('enumMappingProvider');

it('maps title from person', function (array $person, Enum\PersonName\Title $title) {
    expect(Enum\PersonName\Title::fromPerson(Person::make($person)))->toBe($title);
})->with('personTitleProvider');

dataset('enumMappingProvider', function () {
    //
    // ApplicantRole
    //
    yield 'ApplicantRole - Applicant' => [
        fn () => Kinds\Part::applicant(),
        Enum\ApplicantRole::class,
        Enum\ApplicantRole::Borrower,
    ];

    yield 'ApplicantRole - Beneficial Owner' => [
        fn () => Kinds\Part::beneficialOwner(),
        Enum\ApplicantRole::class,
        Enum\ApplicantRole::BeneficialOwner,
    ];

    yield 'ApplicantRole - Director' => [
        fn () => Kinds\Part::director(),
        Enum\ApplicantRole::class,
        Enum\ApplicantRole::Director,
    ];

    yield 'ApplicantRole - Guarantor' => [
        fn () => Kinds\Part::guarantor(),
        Enum\ApplicantRole::class,
        Enum\ApplicantRole::Guarantor,
    ];

    yield 'ApplicantRole - Partner' => [
        fn () => Kinds\Part::partner(),
        Enum\ApplicantRole::class,
        Enum\ApplicantRole::Guarantor,
    ];

    yield 'ApplicantRole - Trustee' => [
        fn () => Kinds\Part::trustee(),
        Enum\ApplicantRole::class,
        Enum\ApplicantRole::Trustee,
    ];

    // Not mapped
    yield 'ApplicantRole - Non-Borrowing Spouse' => [
        fn () => Kinds\Part::nonBorrowingSpouse(),
        Enum\ApplicantRole::class,
        null,
    ];

    yield 'ApplicantRole - Purchaser - Sourcing' => [
        fn () => Kinds\Part::purchaserSourcing(),
        Enum\ApplicantRole::class,
        null,
    ];

    yield 'ApplicantRole - Reference - Accountant' => [
        fn () => Kinds\Part::referenceAccountant(),
        Enum\ApplicantRole::class,
        null,
    ];

    yield 'ApplicantRole - Reference - Business' => [
        fn () => Kinds\Part::referenceBusiness(),
        Enum\ApplicantRole::class,
        null,
    ];

    yield 'ApplicantRole - Reference - Landlord' => [
        fn () => Kinds\Part::referenceLandlord(),
        Enum\ApplicantRole::class,
        null,
    ];

    yield 'ApplicantRole - Reference - Personal' => [
        fn () => Kinds\Part::referencePersonal(),
        Enum\ApplicantRole::class,
        null,
    ];

    //
    // Sex
    //
    yield 'Sex - Male' => [
        fn () => Values\Gender::male(),
        Enum\Sex::class,
        Enum\Sex::Male,
    ];

    yield 'Sex - Female' => [
        fn () => Values\Gender::female(),
        Enum\Sex::class,
        Enum\Sex::Female,
    ];

    //
    // MaritalStatus
    //
    yield 'MaritalStatus - Married' => [
        fn () => Values\MaritalStatus::married(),
        Enum\MaritalStatus\MaritalStatusName::class,
        Enum\MaritalStatus\MaritalStatusName::Married,
    ];

    yield 'MaritalStatus - Single' => [
        fn () => Values\MaritalStatus::single(),
        Enum\MaritalStatus\MaritalStatusName::class,
        Enum\MaritalStatus\MaritalStatusName::Single,
    ];

    yield 'MaritalStatus - DeFacto' => [
        fn () => Values\MaritalStatus::deFacto(),
        Enum\MaritalStatus\MaritalStatusName::class,
        Enum\MaritalStatus\MaritalStatusName::DeFacto,
    ];

    yield 'MaritalStatus - Separated' => [
        fn () => Values\MaritalStatus::separated(),
        Enum\MaritalStatus\MaritalStatusName::class,
        Enum\MaritalStatus\MaritalStatusName::Separated,
    ];

    yield 'MaritalStatus - Divorced' => [
        fn () => Values\MaritalStatus::divorced(),
        Enum\MaritalStatus\MaritalStatusName::class,
        Enum\MaritalStatus\MaritalStatusName::Divorced,
    ];

    yield 'MaritalStatus - Widowed' => [
        fn () => Values\MaritalStatus::widowed(),
        Enum\MaritalStatus\MaritalStatusName::class,
        Enum\MaritalStatus\MaritalStatusName::Widowed,
    ];

    yield 'MaritalStatus - Other' => [
        fn () => Values\MaritalStatus::other(),
        Enum\MaritalStatus\MaritalStatusName::class,
        null,
    ];

    //
    // (Australian) state
    //
    yield 'ACT' => [
        fn () => Values\State::australianCapitalTerritory(),
        Enum\State::class,
        Enum\State::ACT,
    ];

    yield 'NSW' => [
        fn () => Values\State::newSouthWales(),
        Enum\State::class,
        Enum\State::NSW,
    ];

    yield 'NT' => [
        fn () => Values\State::northernTerritory(),
        Enum\State::class,
        Enum\State::NT,
    ];

    yield 'QLD' => [
        fn () => Values\State::queensland(),
        Enum\State::class,
        Enum\State::QLD,
    ];

    yield 'SA' => [
        fn () => Values\State::southAustralia(),
        Enum\State::class,
        Enum\State::SA,
    ];

    yield 'TAS' => [
        fn () => Values\State::tasmania(),
        Enum\State::class,
        Enum\State::TAS,
    ];

    yield 'VIC' => [
        fn () => Values\State::victoria(),
        Enum\State::class,
        Enum\State::VIC,
    ];

    yield 'WA' => [
        fn () => Values\State::westernAustralia(),
        Enum\State::class,
        Enum\State::WA,
    ];

    yield 'Outside Australia' => [
        fn () => Values\State::outsideAustralia(),
        Enum\State::class,
        Enum\State::Other,
    ];

    //
    // (Purchase)Condition
    //
    yield 'New' => [
        fn () => Values\Condition::new(),
        Enum\Condition::class,
        Enum\Condition::New,
    ];

    yield 'Used' => [
        fn () => Values\Condition::used(),
        Enum\Condition::class,
        Enum\Condition::Used,
    ];

    yield 'Demo' => [
        fn () => Values\Condition::demo(),
        Enum\Condition::class,
        Enum\Condition::Demo,
    ];

    //
    // SaleType
    //
    yield 'Dealer' => [
        fn () => Values\SaleType::dealer(),
        Enum\SupplierType::class,
        Enum\SupplierType::LicensedDealer,
    ];

    yield 'Private Sale' => [
        fn () => Values\SaleType::privateSale(),
        Enum\SupplierType::class,
        Enum\SupplierType::PrivateSale,
    ];

    yield 'Refinance' => [
        fn () => Values\SaleType::refinance(),
        Enum\SupplierType::class,
        Enum\SupplierType::Refinance,
    ];

    yield 'Sale & Buyback' => [
        fn () => Values\SaleType::saleBuyback(),
        Enum\SupplierType::class,
        Enum\SupplierType::SaleHireLeaseBack,
    ];

    yield 'Pre-Approval' => [
        fn () => Values\SaleType::preApproval(),
        Enum\SupplierType::class,
        Enum\SupplierType::OtherUnknown,
    ];

    yield 'Purchase' => [
        fn () => Values\SaleType::purchase(),
        Enum\SupplierType::class,
        Enum\SupplierType::OtherUnknown,
    ];

    yield 'Top up' => [
        fn () => Values\SaleType::topup(),
        Enum\SupplierType::class,
        Enum\SupplierType::OtherUnknown,
    ];

    yield 'Variation' => [
        fn () => Values\SaleType::variation(),
        Enum\SupplierType::class,
        Enum\SupplierType::OtherUnknown,
    ];

    //
    // LenderName
    //
    yield 'ANZ' => [
        fn () => Values\FinancialInstitution::ANZ(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::ANZ,
    ];

    yield 'Bank of Melbourne' => [
        fn () => Values\FinancialInstitution::bankOfMelbourne(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::BankOfMelbourne,
    ];

    yield 'Bank of Queensland' => [
        fn () => Values\FinancialInstitution::bankOfQueensland(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::BankOfQueensland,
    ];

    yield 'Bank of South Australia' => [
        fn () => Values\FinancialInstitution::bankOfSouthAustralia(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::BankSA,
    ];

    yield 'Macquarie' => [
        fn () => Values\FinancialInstitution::macquarie(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::MacquarieBank,
    ];

    yield 'NAB' => [
        fn () => Values\FinancialInstitution::NAB(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::NationalAustraliaBank,
    ];

    yield 'Other' => [
        fn () => Values\FinancialInstitution::other(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::Other,
    ];

    yield 'St. George' => [
        fn () => Values\FinancialInstitution::stGeorge(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::StGeorgeBank,
    ];

    yield 'Suncorp Metway' => [
        fn () => Values\FinancialInstitution::suncorpMetway(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::SuncorpBank,
    ];

    yield 'Westpac' => [
        fn () => Values\FinancialInstitution::westpac(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::Westpac,
    ];

    yield 'Adelaide Bank' => [
        fn () => Values\FinancialInstitution::adelaidebank(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::BendigoAdelaideBank,
    ];

    // Everything else will be Other
    yield 'Afterpay' => [
        fn () => Values\FinancialInstitution::afterpay(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::Other,
    ];

    yield 'Latitude' => [
        fn () => Values\FinancialInstitution::latitude(),
        Enum\Lender\LenderName::class,
        Enum\Lender\LenderName::Other,
    ];

    //
    // ResidentialStatus
    //
    yield 'Boarder' => [
        fn () => Values\ResidentialSituation::boarder(),
        Enum\Address\ResidentialStatus::class,
        Enum\Address\ResidentialStatus::Rent,
    ];

    yield 'Employer Provided' => [
        fn () => Values\ResidentialSituation::employerProvided(),
        Enum\Address\ResidentialStatus::class,
        Enum\Address\ResidentialStatus::Other,
    ];

    yield 'Living with parents' => [
        fn () => Values\ResidentialSituation::livingWithParents(),
        Enum\Address\ResidentialStatus::class,
        Enum\Address\ResidentialStatus::LivesWithParents,
    ];

    yield 'Mortgage - Owner Occupied' => [
        fn () => Values\ResidentialSituation::mortgageOwnerOccupied(),
        Enum\Address\ResidentialStatus::class,
        Enum\Address\ResidentialStatus::Mortgage,
    ];

    yield 'Own Outright' => [
        fn () => Values\ResidentialSituation::ownOutright(),
        Enum\Address\ResidentialStatus::class,
        Enum\Address\ResidentialStatus::OwnsOutright,
    ];

    yield 'Renter - Agent' => [
        fn () => Values\ResidentialSituation::renterAgent(),
        Enum\Address\ResidentialStatus::class,
        Enum\Address\ResidentialStatus::Rent,
    ];

    yield 'Renter - Private' => [
        fn () => Values\ResidentialSituation::renterPrivate(),
        Enum\Address\ResidentialStatus::class,
        Enum\Address\ResidentialStatus::Rent,
    ];

    //
    // EmploymentType
    //
    yield 'Full-Time' => [
        fn () => Values\EmploymentJobStatus::fullTime(),
        Enum\EmploymentType::class,
        Enum\EmploymentType::FullTime,
    ];

    yield 'Part-Time' => [
        fn () => Values\EmploymentJobStatus::partTime(),
        Enum\EmploymentType::class,
        Enum\EmploymentType::PartTime,
    ];

    yield 'Casual' => [
        fn () => Values\EmploymentJobStatus::casual(),
        Enum\EmploymentType::class,
        Enum\EmploymentType::Temporary,
    ];

    yield 'Contract' => [
        fn () => Values\EmploymentJobStatus::contract(),
        Enum\EmploymentType::class,
        Enum\EmploymentType::Contractor,
    ];

    yield 'Self-Employed - Sole-Trader' => [
        fn () => Values\EmploymentJobStatus::selfEmployedSoleTrader(),
        Enum\EmploymentType::class,
        Enum\EmploymentType::SelfEmployed,
    ];

    yield 'Self-Employed - Company' => [
        fn () => Values\EmploymentJobStatus::selfEmployedCompany(),
        Enum\EmploymentType::class,
        Enum\EmploymentType::SelfEmployed,
    ];

    yield 'Self-Employed - Other' => [
        fn () => Values\EmploymentJobStatus::selfEmployedOther(),
        Enum\EmploymentType::class,
        Enum\EmploymentType::SelfEmployed,
    ];

    yield 'Not Gainfully Employed' => [
        fn () => Values\EmploymentJobStatus::notGainFullyEmployed(),
        Enum\EmploymentType::class,
        Enum\EmploymentType::Unemployed,
    ];

    yield 'Other Income' => [
        fn () => Values\EmploymentJobStatus::otherIncome(),
        Enum\EmploymentType::class,
        Enum\EmploymentType::Other,
    ];
});

dataset('personTitleProvider', function () {
    yield 'Male - Unmarried' => [
        [
            'gender' => 'Male',
            'marital_status' => 'Single',
        ],
        Enum\PersonName\Title::Mr,
    ];

    yield 'Male - Married' => [
        [
            'gender' => 'Male',
            'marital_status' => 'Married',
        ],
        Enum\PersonName\Title::Mr,
    ];

    yield 'Female - Unmarried' => [
        [
            'gender' => 'Female',
            'marital_status' => 'Single',
        ],
        Enum\PersonName\Title::Ms,
    ];

    yield 'Female - Married' => [
        [
            'gender' => 'Female',
            'marital_status' => 'Married',
        ],
        Enum\PersonName\Title::Mrs,
    ];
});
