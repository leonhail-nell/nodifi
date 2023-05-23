<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\Enum as WestpacEnum;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds as NodifiKind;
use App\Nodifi\Enum\Values as NodifiValue;
use Tests\TestCase;
use UnitEnum;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class EnumMappingTest extends TestCase
{
    /**
     * @test
     *
     * @param  class-string<\UnitEnum>  $enum
     *
     * @dataProvider enumMappingProvider
     */
    public function it_correctly_maps_to_westpac(callable $nodifi, ?string $enum, ?UnitEnum $expected)
    {
        $this->assertSame($expected, $enum::fromNodifi($nodifi()));
    }

    /**
     * @test
     *
     * @dataProvider personTitleProvider
     */
    public function it_maps_title_from_person(array $person, WestpacEnum\PersonName\Title $title)
    {
        $this->assertSame($title, WestpacEnum\PersonName\Title::fromPerson(Person::make($person)));
    }

    public function enumMappingProvider(): iterable
    {
        //
        // ApplicantRole
        //
        yield 'ApplicantRole - Applicant' => [
            fn () => NodifiKind\Part::applicant(),
            WestpacEnum\ApplicantRole::class,
            WestpacEnum\ApplicantRole::Borrower,
        ];
        yield 'ApplicantRole - Beneficial Owner' => [
            fn () => NodifiKind\Part::beneficialOwner(),
            WestpacEnum\ApplicantRole::class,
            WestpacEnum\ApplicantRole::BeneficialOwner,
        ];
        yield 'ApplicantRole - Director' => [
            fn () => NodifiKind\Part::director(),
            WestpacEnum\ApplicantRole::class,
            WestpacEnum\ApplicantRole::Director,
        ];
        yield 'ApplicantRole - Guarantor' => [
            fn () => NodifiKind\Part::guarantor(),
            WestpacEnum\ApplicantRole::class,
            WestpacEnum\ApplicantRole::Guarantor,
        ];
        yield 'ApplicantRole - Trustee' => [
            fn () => NodifiKind\Part::trustee(),
            WestpacEnum\ApplicantRole::class,
            WestpacEnum\ApplicantRole::Trustee,
        ];

        // Not mapped
        yield 'ApplicantRole - Non-Borrowing Spouse' => [
            fn () => NodifiKind\Part::nonBorrowingSpouse(),
            WestpacEnum\ApplicantRole::class,
            null,
        ];
        yield 'ApplicantRole - Partner' => [
            fn () => NodifiKind\Part::partner(),
            WestpacEnum\ApplicantRole::class,
            null,
        ];
        yield 'ApplicantRole - Purchaser - Sourcing' => [
            fn () => NodifiKind\Part::purchaserSourcing(),
            WestpacEnum\ApplicantRole::class,
            null,
        ];
        yield 'ApplicantRole - Reference - Accountant' => [
            fn () => NodifiKind\Part::referenceAccountant(),
            WestpacEnum\ApplicantRole::class,
            null,
        ];
        yield 'ApplicantRole - Reference - Business' => [
            fn () => NodifiKind\Part::referenceBusiness(),
            WestpacEnum\ApplicantRole::class,
            null,
        ];
        yield 'ApplicantRole - Reference - Landlord' => [
            fn () => NodifiKind\Part::referenceLandlord(),
            WestpacEnum\ApplicantRole::class,
            null,
        ];
        yield 'ApplicantRole - Reference - Personal' => [
            fn () => NodifiKind\Part::referencePersonal(),
            WestpacEnum\ApplicantRole::class,
            null,
        ];

        //
        // ApplicantType
        //
        yield 'ApplicantType - Company' => [
            fn () => NodifiKind\Loan::company(),
            WestpacEnum\ApplicantType::class,
            WestpacEnum\ApplicantType::Company,
        ];
        yield 'ApplicantType - Partnership' => [
            fn () => NodifiKind\Loan::partnership(),
            WestpacEnum\ApplicantType::class,
            null,
        ];
        yield 'ApplicantType - Trust' => [
            fn () => NodifiKind\Loan::trust(),
            WestpacEnum\ApplicantType::class,
            WestpacEnum\ApplicantType::Trust,
        ];
        yield 'ApplicantType - Individual' => [
            fn () => NodifiKind\Loan::individual(),
            WestpacEnum\ApplicantType::class,
            WestpacEnum\ApplicantType::Individual,
        ];
        yield 'ApplicantType - Sole Trader' => [
            fn () => NodifiKind\Loan::soleTrader(),
            WestpacEnum\ApplicantType::class,
            WestpacEnum\ApplicantType::Individual,
        ];

        //
        // Sex
        //
        yield 'Sex - Male' => [
            fn () => NodifiValue\Gender::male(),
            WestpacEnum\Sex::class,
            WestpacEnum\Sex::Male,
        ];
        yield 'Sex - Female' => [
            fn () => NodifiValue\Gender::female(),
            WestpacEnum\Sex::class,
            WestpacEnum\Sex::Female,
        ];

        //
        // MaritalStatus
        //
        yield 'MaritalStatus - Married' => [
            fn () => NodifiValue\MaritalStatus::married(),
            WestpacEnum\MaritalStatus\MaritalStatusName::class,
            WestpacEnum\MaritalStatus\MaritalStatusName::Married,
        ];
        yield 'MaritalStatus - Single' => [
            fn () => NodifiValue\MaritalStatus::single(),
            WestpacEnum\MaritalStatus\MaritalStatusName::class,
            WestpacEnum\MaritalStatus\MaritalStatusName::Single,
        ];
        yield 'MaritalStatus - DeFacto' => [
            fn () => NodifiValue\MaritalStatus::deFacto(),
            WestpacEnum\MaritalStatus\MaritalStatusName::class,
            WestpacEnum\MaritalStatus\MaritalStatusName::DeFacto,
        ];
        yield 'MaritalStatus - Separated' => [
            fn () => NodifiValue\MaritalStatus::separated(),
            WestpacEnum\MaritalStatus\MaritalStatusName::class,
            WestpacEnum\MaritalStatus\MaritalStatusName::Separated,
        ];
        yield 'MaritalStatus - Divorced' => [
            fn () => NodifiValue\MaritalStatus::divorced(),
            WestpacEnum\MaritalStatus\MaritalStatusName::class,
            WestpacEnum\MaritalStatus\MaritalStatusName::Divorced,
        ];
        yield 'MaritalStatus - Widowed' => [
            fn () => NodifiValue\MaritalStatus::widowed(),
            WestpacEnum\MaritalStatus\MaritalStatusName::class,
            WestpacEnum\MaritalStatus\MaritalStatusName::Widowed,
        ];
        yield 'MaritalStatus - Other' => [
            fn () => NodifiValue\MaritalStatus::other(),
            WestpacEnum\MaritalStatus\MaritalStatusName::class,
            null,
        ];

        //
        // (Australian) state
        //
        yield 'ACT' => [
            fn () => NodifiValue\State::australianCapitalTerritory(),
            WestpacEnum\State::class,
            WestpacEnum\State::ACT,
        ];
        yield 'NSW' => [
            fn () => NodifiValue\State::newSouthWales(),
            WestpacEnum\State::class,
            WestpacEnum\State::NSW,
        ];
        yield 'NT' => [
            fn () => NodifiValue\State::northernTerritory(),
            WestpacEnum\State::class,
            WestpacEnum\State::NT,
        ];
        yield 'QLD' => [
            fn () => NodifiValue\State::queensland(),
            WestpacEnum\State::class,
            WestpacEnum\State::QLD,
        ];
        yield 'SA' => [
            fn () => NodifiValue\State::southAustralia(),
            WestpacEnum\State::class,
            WestpacEnum\State::SA,
        ];
        yield 'TAS' => [
            fn () => NodifiValue\State::tasmania(),
            WestpacEnum\State::class,
            WestpacEnum\State::TAS,
        ];
        yield 'VIC' => [
            fn () => NodifiValue\State::victoria(),
            WestpacEnum\State::class,
            WestpacEnum\State::VIC,
        ];
        yield 'WA' => [
            fn () => NodifiValue\State::westernAustralia(),
            WestpacEnum\State::class,
            WestpacEnum\State::WA,
        ];
        yield 'Outside Australia' => [
            fn () => NodifiValue\State::outsideAustralia(),
            WestpacEnum\State::class,
            WestpacEnum\State::Other,
        ];

        //
        // (Purchase)Condition
        //
        yield 'New' => [
            fn () => NodifiValue\Condition::new(),
            WestpacEnum\Condition::class,
            WestpacEnum\Condition::New,
        ];
        yield 'Used' => [
            fn () => NodifiValue\Condition::used(),
            WestpacEnum\Condition::class,
            WestpacEnum\Condition::Used,
        ];
        yield 'Demo' => [
            fn () => NodifiValue\Condition::demo(),
            WestpacEnum\Condition::class,
            WestpacEnum\Condition::Demo,
        ];

        //
        // SaleType
        //
        yield 'Dealer' => [
            fn () => NodifiValue\SaleType::dealer(),
            WestpacEnum\SupplierType::class,
            WestpacEnum\SupplierType::LicensedDealer,
        ];
        yield 'Private Sale' => [
            fn () => NodifiValue\SaleType::privateSale(),
            WestpacEnum\SupplierType::class,
            WestpacEnum\SupplierType::PrivateSale,
        ];
        yield 'Refinance' => [
            fn () => NodifiValue\SaleType::refinance(),
            WestpacEnum\SupplierType::class,
            WestpacEnum\SupplierType::Refinance,
        ];
        yield 'Sale & Buyback' => [
            fn () => NodifiValue\SaleType::saleBuyback(),
            WestpacEnum\SupplierType::class,
            WestpacEnum\SupplierType::SaleHireLeaseBack,
        ];
        yield 'Pre-Approval' => [
            fn () => NodifiValue\SaleType::preApproval(),
            WestpacEnum\SupplierType::class,
            WestpacEnum\SupplierType::OtherUnknown,
        ];
        yield 'Purchase' => [
            fn () => NodifiValue\SaleType::purchase(),
            WestpacEnum\SupplierType::class,
            WestpacEnum\SupplierType::OtherUnknown,
        ];
        yield 'Top up' => [
            fn () => NodifiValue\SaleType::topup(),
            WestpacEnum\SupplierType::class,
            WestpacEnum\SupplierType::OtherUnknown,
        ];
        yield 'Variation' => [
            fn () => NodifiValue\SaleType::variation(),
            WestpacEnum\SupplierType::class,
            WestpacEnum\SupplierType::OtherUnknown,
        ];

        //
        // LenderName
        //
        yield 'ANZ' => [
            fn () => NodifiValue\FinancialInstitution::ANZ(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::ANZ,
        ];
        yield 'Bank of Melbourne' => [
            fn () => NodifiValue\FinancialInstitution::bankOfMelbourne(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::BankOfMelbourne,
        ];
        yield 'Bank of Queensland' => [
            fn () => NodifiValue\FinancialInstitution::bankOfQueensland(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::BankOfQueensland,
        ];
        yield 'Bank of South Australia' => [
            fn () => NodifiValue\FinancialInstitution::bankOfSouthAustralia(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::BankSA,
        ];
        yield 'Macquarie' => [
            fn () => NodifiValue\FinancialInstitution::macquarie(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::MacquarieBank,
        ];
        yield 'NAB' => [
            fn () => NodifiValue\FinancialInstitution::NAB(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::NationalAustraliaBank,
        ];
        yield 'Other' => [
            fn () => NodifiValue\FinancialInstitution::other(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::Other,
        ];
        yield 'St. George' => [
            fn () => NodifiValue\FinancialInstitution::stGeorge(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::StGeorgeBank,
        ];
        yield 'Suncorp Metway' => [
            fn () => NodifiValue\FinancialInstitution::suncorpMetway(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::SuncorpBank,
        ];
        yield 'Westpac' => [
            fn () => NodifiValue\FinancialInstitution::westpac(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::Westpac,
        ];
        yield 'Adelaide Bank' => [
            fn () => NodifiValue\FinancialInstitution::adelaidebank(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::BendigoAdelaideBank,
        ];
        // Everything else will be Other
        yield 'Afterpay' => [
            fn () => NodifiValue\FinancialInstitution::afterpay(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::Other,
        ];
        yield 'Latitude' => [
            fn () => NodifiValue\FinancialInstitution::latitude(),
            WestpacEnum\Lender\LenderName::class,
            WestpacEnum\Lender\LenderName::Other,
        ];

        //
        // ResidentialStatus
        //
        yield 'Boarder' => [
            fn () => NodifiValue\ResidentialSituation::boarder(),
            WestpacEnum\Address\ResidentialStatus::class,
            WestpacEnum\Address\ResidentialStatus::Rent,
        ];
        yield 'Employer Provided' => [
            fn () => NodifiValue\ResidentialSituation::employerProvided(),
            WestpacEnum\Address\ResidentialStatus::class,
            WestpacEnum\Address\ResidentialStatus::Other,
        ];
        yield 'Living with parents' => [
            fn () => NodifiValue\ResidentialSituation::livingWithParents(),
            WestpacEnum\Address\ResidentialStatus::class,
            WestpacEnum\Address\ResidentialStatus::LivesWithParents,
        ];
        yield 'Mortgage - Owner Occupied' => [
            fn () => NodifiValue\ResidentialSituation::mortgageOwnerOccupied(),
            WestpacEnum\Address\ResidentialStatus::class,
            WestpacEnum\Address\ResidentialStatus::Mortgage,
        ];
        yield 'Own Outright' => [
            fn () => NodifiValue\ResidentialSituation::ownOutright(),
            WestpacEnum\Address\ResidentialStatus::class,
            WestpacEnum\Address\ResidentialStatus::OwnsOutright,
        ];
        yield 'Renter - Agent' => [
            fn () => NodifiValue\ResidentialSituation::renterAgent(),
            WestpacEnum\Address\ResidentialStatus::class,
            WestpacEnum\Address\ResidentialStatus::Rent,
        ];
        yield 'Renter - Private' => [
            fn () => NodifiValue\ResidentialSituation::renterPrivate(),
            WestpacEnum\Address\ResidentialStatus::class,
            WestpacEnum\Address\ResidentialStatus::Rent,
        ];

        //
        // EmploymentType
        //
        yield 'Full-Time' => [
            fn () => NodifiValue\EmploymentJobStatus::fullTime(),
            WestpacEnum\EmploymentType::class,
            WestpacEnum\EmploymentType::FullTime,
        ];
        yield 'Part-Time' => [
            fn () => NodifiValue\EmploymentJobStatus::partTime(),
            WestpacEnum\EmploymentType::class,
            WestpacEnum\EmploymentType::PartTime,
        ];
        yield 'Casual' => [
            fn () => NodifiValue\EmploymentJobStatus::casual(),
            WestpacEnum\EmploymentType::class,
            WestpacEnum\EmploymentType::Temporary,
        ];
        yield 'Contract' => [
            fn () => NodifiValue\EmploymentJobStatus::contract(),
            WestpacEnum\EmploymentType::class,
            WestpacEnum\EmploymentType::Contractor,
        ];
        yield 'Self-Employed - Sole-Trader' => [
            fn () => NodifiValue\EmploymentJobStatus::selfEmployedSoleTrader(),
            WestpacEnum\EmploymentType::class,
            WestpacEnum\EmploymentType::SelfEmployed,
        ];
        yield 'Self-Employed - Company' => [
            fn () => NodifiValue\EmploymentJobStatus::selfEmployedCompany(),
            WestpacEnum\EmploymentType::class,
            WestpacEnum\EmploymentType::SelfEmployed,
        ];
        yield 'Self-Employed - Other' => [
            fn () => NodifiValue\EmploymentJobStatus::selfEmployedOther(),
            WestpacEnum\EmploymentType::class,
            WestpacEnum\EmploymentType::SelfEmployed,
        ];
        yield 'Not Gainfully Employed' => [
            fn () => NodifiValue\EmploymentJobStatus::notGainFullyEmployed(),
            WestpacEnum\EmploymentType::class,
            WestpacEnum\EmploymentType::Unemployed,
        ];
        yield 'Other Income' => [
            fn () => NodifiValue\EmploymentJobStatus::otherIncome(),
            WestpacEnum\EmploymentType::class,
            WestpacEnum\EmploymentType::Other,
        ];
    }

    public function personTitleProvider(): iterable
    {
        yield 'Male - Unmarried' => [
            [
                'gender' => 'Male',
                'marital_status' => 'Single',
            ],
            WestpacEnum\PersonName\Title::Mr,
        ];
        yield 'Male - Married' => [
            [
                'gender' => 'Male',
                'marital_status' => 'Married',
            ],
            WestpacEnum\PersonName\Title::Mr,
        ];
        yield 'Female - Unmarried' => [
            [
                'gender' => 'Female',
                'marital_status' => 'Single',
            ],
            WestpacEnum\PersonName\Title::Ms,
        ];
        yield 'Female - Married' => [
            [
                'gender' => 'Female',
                'marital_status' => 'Married',
            ],
            WestpacEnum\PersonName\Title::Mrs,
        ];
    }
}
