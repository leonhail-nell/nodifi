<?php

namespace Tests\Feature\SupportingDocuments;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Calculation;
use App\Models\Application\Income;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\RequiredDocument;
use App\SupportingDocuments\Requirement;
use App\SupportingDocuments\Requirements\BankStatements;
use App\SupportingDocuments\Requirements\ProofOfIdentity;
use App\SupportingDocuments\Requirements\ProofOfIncome;
use App\SupportingDocuments\Requirements\ProofOfProperty;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('SupportingDocuments')]
class RequirementTest extends TenantedTestCase
{
    public static function requiredPersonProvider(): iterable
    {
        // Bank statements
        yield 'Centrelink' => [
            BankStatements::class,
            fn () => Person::factory()->withCentrelinkIncome()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'bank_statement.centrelink',
            'person_:person_bank_statement_centrelink_statement',
        ];

        yield 'Unsecured loan' => [
            BankStatements::class,
            fn () => Person::factory()
                ->for(Application::factory()->has(Loan::factory()->unsecured()))
                ->create(),
            'bank_statement.unsecuredLoan',
            'person_:person_bank_statement_bank_statement',
        ];

        // Proof of identity
        yield 'Drivers licence' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withDriversLicence()->withoutPassport()->withoutMedicare()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.driversLicence',
            'person_:person_proof_of_identity_drivers_licence',
        ];

        yield 'Passport' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withPassport()->withoutDriversLicence()->withoutMedicare()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.passport',
            'person_:person_proof_of_identity_passport',
        ];

        yield 'Medicare' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withMedicare()->withoutDriversLicence()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.medicare',
            'person_:person_proof_of_identity_medicare_card',
        ];

        yield 'Citizenship' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->otherCitizenship()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.citizenship',
            'person_:person_proof_of_identity_vevo_visa_documentation',
        ];

        // Proof of income
        yield 'PAYG income' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withPaygIncome()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_income.payg',
            'person_:person_proof_of_income_payg_payslip',
        ];

        yield 'Rental income' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withRentalIncome()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_income.rental',
            'person_:person_proof_of_income_rental_income_statement',
        ];

        yield 'Individual tax return - Self-Employed Sole Trader' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedSoleTraderIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.individualTaxReturn',
            'person_:person_proof_of_income_individual_tax_return',
        ];

        yield 'Individual tax return - Self-Employed Company' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedCompanyIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.individualTaxReturn',
            'person_:person_proof_of_income_individual_tax_return',
        ];

        yield 'Individual tax return - Self-Employed Other' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedOtherIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.individualTaxReturn',
            'person_:person_proof_of_income_individual_tax_return',
        ];

        yield 'Notice of assessment - Self-Employed Sole Trader' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedSoleTraderIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
            'person_:person_proof_of_income_notice_of_assessment',
        ];

        yield 'Notice of assessment - Self-Employed Company' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedCompanyIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
            'person_:person_proof_of_income_notice_of_assessment',
        ];

        yield 'Notice of assessment - Self-Employed Other' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedOtherIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
            'person_:person_proof_of_income_notice_of_assessment',
        ];

        yield 'Certified trust deed - primary person - individual trustee' => [
            ProofOfIncome::class,
            fn () => Person::factory()
                ->for(
                    Application::factory()
                        ->has(Loan::factory()->consumerCompany())
                        ->has(Calculation::factory()->commercialTrustIndividualTrustee())
                )
                ->create(),
            'proof_of_income.certifiedTrustDeed',
            'person_:person_proof_of_income_certified_trust_deed',
        ];

        yield 'Certified trust deed - primary person - company trustee' => [
            ProofOfIncome::class,
            fn () => Person::factory()
                ->for(
                    Application::factory()
                        ->has(Loan::factory()->consumerCompany())
                        ->has(Calculation::factory()->commercialTrustCompanyTrustee())
                )
                ->create(),
            'proof_of_income.certifiedTrustDeed',
            'person_:person_proof_of_income_certified_trust_deed',
        ];
    }

    public static function requiredAssetProvider(): iterable
    {
        // Proof of property
        yield 'Owner Occupied' => [
            ProofOfProperty::class,
            fn () => Asset::factory()->ownerOccupied()->create(),
            'proof_of_property.ratesNotice',
            'asset_:asset_proof_of_property_council_rates_notice',
        ];

        yield 'Investment property' => [
            ProofOfProperty::class,
            fn () => Asset::factory()->investmentProperty()->create(),
            'proof_of_property.ratesNotice',
            'asset_:asset_proof_of_property_council_rates_notice',
        ];
    }

    public static function omissionPersonProvider(): iterable
    {
        // Bank statements
        yield 'Centrelink' => [
            BankStatements::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->has(Income::factory()->currentPaygEmployment())
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'bank_statement.centrelink',
        ];

        yield 'Unsecured loan' => [
            BankStatements::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'bank_statement.unsecured',
        ];

        // Proof of identity
        yield 'Drivers licence' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.driversLicence',
        ];

        yield 'Passport' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.passport',
        ];

        yield 'Medicare' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.medicare',
        ];

        yield 'Citizenship' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.citizenship',
        ];

        // Proof of income
        yield 'PAYG income' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()->withCentrelinkIncome()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_income.payg',
        ];

        yield 'Rental income' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_income.rental',
        ];

        yield 'Individual tax return - Self-Employed Sole Trader' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()->withSelfEmployedSoleTraderIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.individualTaxReturn',
        ];

        yield 'Individual tax return - Self-Employed Company' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()->withSelfEmployedCompanyIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.individualTaxReturn',
        ];

        yield 'Individual tax return - Self-Employed Other' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()->withSelfEmployedOtherIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.individualTaxReturn',
        ];

        yield 'Notice of assessment - Self-Employed Sole Trader' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()->withSelfEmployedSoleTraderIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
        ];

        yield 'Notice of assessment - Self-Employed Company' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()->withSelfEmployedCompanyIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
        ];

        yield 'Notice of assessment - Self-Employed Other' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withoutDriversLicence()->withoutMedicare()->withoutPassport()->withSelfEmployedOtherIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
        ];

        yield 'Certified trust deed - primary person - individual trustee' => [
            ProofOfIncome::class,
            fn () => Person::factory()->primaryPerson()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->for(
                    Application::factory()
                        ->has(Loan::factory()->consumerCompany())
                        ->has(Calculation::factory())
                )
                ->create(),
            'proof_of_income.certifiedTrustDeed',
        ];

        yield 'Certified trust deed - primary person - company trustee' => [
            ProofOfIncome::class,
            fn () => Person::factory()->primaryPerson()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->for(
                    Application::factory()
                        ->has(Loan::factory()->consumerCompany())
                        ->has(Calculation::factory())
                )
                ->create(),
            'proof_of_income.certifiedTrustDeed',
        ];
    }

    public static function omissionAssetProvider(): iterable
    {
        yield 'Owner occupied' => [
            ProofOfProperty::class,
            fn () => Asset::factory()->bus()->create(),
            'proof_of_property.ratesNotice',
        ];
    }

    public static function personRequirementCategoryProvider(): array
    {
        return [
            'Bank Statements' => [
                BankStatements::class,
                'Bank Statements',
                'bank_statement',
            ],
            'Proof of Identity' => [
                ProofOfIdentity::class,
                'Proof Of Identity',
                'proof_of_identity',
            ],
            'Proof of Income' => [
                ProofOfIncome::class,
                'Proof Of Income',
                'proof_of_income',
            ],
        ];
    }

    public static function assetRequirementCategoryProvider(): array
    {
        return [
            'Proof of Property' => [
                ProofOfProperty::class,
                'Proof Of Property',
                'proof_of_property',
            ],
        ];
    }

    /**
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    #[DataProvider('personRequirementCategoryProvider')]
    #[Test]
    public function it_correctly_resolves_person_requirement_name_category_and_prefix(
        string $requirement,
        string $name,
        string $category,
    ): void {
        $person = Person::factory()
            ->withoutIdentification()
            ->for(Application::factory()->has(Loan::factory()))
            ->create();

        tap($requirement::make($person), function (Requirement $requirement) use ($name, $category) {
            $this->assertSame($name, $requirement->name());
            $this->assertSame($category, $requirement->category());
            $this->assertFalse($requirement->requiresDocuments());
        });
    }

    /**
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    #[DataProvider('assetRequirementCategoryProvider')]
    #[Test]
    public function it_correctly_resolves_asset_requirement_name_and_category(
        string $requirement,
        string $name,
        string $category,
    ): void {
        $asset = Asset::factory()->create();

        tap($requirement::make($asset), function (Requirement $requirement) use ($name, $category) {
            $this->assertSame($name, $requirement->name());
            $this->assertSame($category, $requirement->category());
            $this->assertFalse($requirement->requiresDocuments());
        });
    }

    /**
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    #[DataProvider('requiredPersonProvider')]
    #[Test]
    public function it_returns_keys_when_person_documents_are_required(
        string $requirement,
        callable $person,
        string $languageKey,
        string $prefix,
    ): void {
        $person = $person();

        tap($requirement::make($person, primaryPerson: $person), function (Requirement $requirement) use ($languageKey, $prefix) {
            $label = __("supportingDocuments.label.{$languageKey}");

            $this->assertTrue(
                $requirement->requirements()->where(fn (RequiredDocument $document) => $document->label() === $label)->isNotEmpty()
            );

            $this->assertTrue($requirement->requiresDocuments());

            $this->assertEqualsCanonicalizing([
                'upload_prefix' => __($prefix, [
                    'person' => $requirement->owner->id,
                ]),
                'description' => __("supportingDocuments.description.{$languageKey}"),
                'paths' => [],
            ], $requirement->toArray()[$label]);
        });
    }

    /**
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    #[DataProvider('requiredAssetProvider')]
    #[Test]
    public function it_returns_keys_when_asset_documents_are_required(
        string $requirement,
        callable $asset,
        string $languageKey,
        string $prefix,
    ): void {
        $asset = $asset();

        tap($requirement::make($asset), function (Requirement $requirement) use ($languageKey, $prefix) {
            $label = __("supportingDocuments.label.{$languageKey}");

            $this->assertTrue(
                $requirement->requirements()->where(fn (RequiredDocument $document) => $document->label() === $label)->isNotEmpty()
            );

            $this->assertEqualsCanonicalizing([
                'upload_prefix' => __($prefix, [
                    'asset' => $requirement->owner->id,
                ]),
                'description' => __("supportingDocuments.description.{$languageKey}"),
                'paths' => [],
            ], $requirement->toArray()[$label]);
        });
    }

    /**
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    #[DataProvider('omissionPersonProvider')]
    #[Test]
    public function it_omits_keys_when_person_documents_are_not_required(
        string $requirement,
        callable $person,
        string $languageKey,
    ): void {
        $label = __("supportingDocuments.label.{$languageKey}");

        tap($requirement::make($person = $person(), primaryPerson: $person), function (Requirement $requirement) use ($label) {
            $this->assertFalse($requirement->requirements()->has($label));

            $this->assertArrayNotHasKey($label, $requirement->toArray());
        });
    }

    /**
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    #[DataProvider('omissionAssetProvider')]
    #[Test]
    public function it_omits_keys_when_asset_documents_are_not_required(
        string $requirement,
        callable $asset,
        string $languageKey,
    ): void {
        $label = __("supportingDocuments.label.{$languageKey}");

        tap($requirement::make($asset = $asset()), function (Requirement $requirement) use ($label) {
            $this->assertFalse($requirement->requirements()->has($label));

            $this->assertArrayNotHasKey($label, $requirement->toArray());
        });
    }
}
