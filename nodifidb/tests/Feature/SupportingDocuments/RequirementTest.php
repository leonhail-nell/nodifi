<?php

namespace Tests\Feature\SupportingDocuments;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Calculation;
use App\Models\Application\Income;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\SupportingDocuments\Requirement;
use App\SupportingDocuments\Requirements\BankStatements;
use App\SupportingDocuments\Requirements\ProofOfIdentity;
use App\SupportingDocuments\Requirements\ProofOfIncome;
use App\SupportingDocuments\Requirements\ProofOfProperty;
use Tests\TenantedTestCase;

/**
 * @group SupportingDocuments
 */
class RequirementTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider personRequirementCategoryProvider
     *
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    public function it_correctly_resolves_person_requirement_name_category_and_prefix(
        string $requirement,
        string $name,
        string $category,
        string $documentPrefix
    ) {
        $person = Person::factory()
            ->for(Application::factory()->has(Loan::factory()))
            ->create();

        tap($requirement::make($person), function (Requirement $requirement) use ($person, $name, $category, $documentPrefix) {
            $this->assertSame($name, $requirement->name());
            $this->assertSame($category, $requirement->category());
            $this->assertSame(__($documentPrefix, [
                'person' => $person->id,
            ]), $requirement->documentPrefix());
        });
    }

    /**
     * @test
     *
     * @dataProvider assetRequirementCategoryProvider
     *
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    public function it_correctly_resolves_asset_requirement_name_and_category(
        string $requirement,
        string $name,
        string $category,
        string $documentPrefix
    ) {
        $asset = Asset::factory()->create();

        tap($requirement::make($asset), function (Requirement $requirement) use ($asset, $name, $category, $documentPrefix) {
            $this->assertSame($name, $requirement->name());
            $this->assertSame($category, $requirement->category());
            $this->assertSame(__($documentPrefix, [
                'asset' => $asset->id,
            ]), $requirement->documentPrefix());
        });
    }

    /**
     * @test
     *
     * @dataProvider requiredPersonProvider
     *
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    public function it_returns_keys_when_person_documents_are_required(
        string $requirement,
        callable $person,
        string $languageKey,
        string $documentPrefix
    ) {
        $person = $person();

        tap($requirement::make($person, primaryPerson: $person), function (Requirement $requirement) use ($person, $languageKey, $documentPrefix) {
            $label = __("supportingDocuments.label.{$languageKey}");

            $this->assertTrue($requirement->requirements()->has($label));

            $this->assertSame(
                __("supportingDocuments.description.{$languageKey}"),
                $requirement->toArray()['requirements'][$label]
            );

            $this->assertSame(__($documentPrefix, [
                'person' => $person->id,
            ]), $requirement->toArray()['document_prefix']);
        });
    }

    /**
     * @test
     *
     * @dataProvider requiredAssetProvider
     *
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    public function it_returns_keys_when_asset_documents_are_required(
        string $requirement,
        callable $asset,
        string $languageKey,
        string $documentPrefix
    ) {
        $asset = $asset();

        tap($requirement::make($asset), function (Requirement $requirement) use ($asset, $languageKey, $documentPrefix) {
            $label = __("supportingDocuments.label.{$languageKey}");

            $this->assertTrue($requirement->requirements()->has($label));

            $this->assertSame(
                __("supportingDocuments.description.{$languageKey}"),
                $requirement->toArray()['requirements'][$label]
            );

            $this->assertSame(__($documentPrefix, [
                'asset' => $asset->id,
            ]), $requirement->toArray()['document_prefix']);
        });
    }

    /**
     *  @test
     *
     *  @dataProvider omissionPersonProvider
     *
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    public function it_omits_keys_when_person_documents_are_not_required(
        string $requirement,
        callable $person,
        string $languageKey
    ) {
        $label = __("supportingDocuments.label.{$languageKey}");

        tap($requirement::make($person = $person(), primaryPerson: $person), function (Requirement $requirement) use ($label) {
            $this->assertFalse($requirement->requirements()->has($label));

            $this->assertArrayNotHasKey($label, $requirement->toArray()['requirements']);
        });
    }

    /**
     *  @test
     *
     *  @dataProvider omissionAssetProvider
     *
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    public function it_omits_keys_when_asset_documents_are_not_required(
        string $requirement,
        callable $asset,
        string $languageKey
    ) {
        $label = __("supportingDocuments.label.{$languageKey}");

        tap($requirement::make($asset = $asset()), function (Requirement $requirement) use ($label) {
            $this->assertFalse($requirement->requirements()->has($label));

            $this->assertArrayNotHasKey($label, $requirement->toArray()['requirements']);
        });
    }

    public function requiredPersonProvider(): iterable
    {
        // Bank statements
        yield 'Centrelink' => [
            BankStatements::class,
            fn () => Person::factory()->withCentrelinkIncome()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'bank_statement.centrelink',
            'person_:person_bank_statement',
        ];

        yield 'Unsecured loan' => [
            BankStatements::class,
            fn () => Person::factory()
                ->for(Application::factory()->has(Loan::factory()->unsecured()))
                ->create(),
            'bank_statement.unsecuredLoan',
            'person_:person_bank_statement',
        ];

        // Proof of identity
        yield 'Drivers licence' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withDriversLicence()->withoutPassport()->withoutMedicare()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.driversLicence',
            'person_:person_proof_of_identity',
        ];

        yield 'Passport' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withPassport()->withoutDriversLicence()->withoutMedicare()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.passport',
            'person_:person_proof_of_identity',
        ];

        yield 'Medicare' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withMedicare()->withoutDriversLicence()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.medicare',
            'person_:person_proof_of_identity',
        ];

        yield 'Citizenship' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->otherCitizenship()->withoutDriversLicence()->withoutMedicare()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.citizenship',
            'person_:person_proof_of_identity',
        ];

        // Proof of income
        yield 'PAYG income' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withPaygIncome()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_income.payg',
            'person_:person_proof_of_income',
        ];

        yield 'Rental income' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withRentalIncome()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_income.rental',
            'person_:person_proof_of_income',
        ];

        yield 'Individual tax return - Self-Employed Sole Trader' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedSoleTraderIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.individualTaxReturn',
            'person_:person_proof_of_income',
        ];

        yield 'Individual tax return - Self-Employed Company' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedCompanyIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.individualTaxReturn',
            'person_:person_proof_of_income',
        ];

        yield 'Individual tax return - Self-Employed Other' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedOtherIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.individualTaxReturn',
            'person_:person_proof_of_income',
        ];

        yield 'Notice of assessment - Self-Employed Sole Trader' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedSoleTraderIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
            'person_:person_proof_of_income',
        ];

        yield 'Notice of assessment - Self-Employed Company' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedCompanyIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
            'person_:person_proof_of_income',
        ];

        yield 'Notice of assessment - Self-Employed Other' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedOtherIncome()
                ->for(Application::factory()->has(Loan::factory()->consumerCompany()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
            'person_:person_proof_of_income',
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
            'person_:person_proof_of_income',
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
            'person_:person_proof_of_income',
        ];
    }

    public function requiredAssetProvider(): iterable
    {
        // Proof of property
        yield 'Owner Occupied' => [
            ProofOfProperty::class,
            fn () => Asset::factory()->ownerOccupied()->create(),
            'proof_of_property.ratesNotice',
            'asset_:asset_proof_of_property',
        ];

        yield 'Investment property' => [
            ProofOfProperty::class,
            fn () => Asset::factory()->investmentProperty()->create(),
            'proof_of_property.ratesNotice',
            'asset_:asset_proof_of_property',
        ];
    }

    public function omissionPersonProvider(): iterable
    {
        // Bank statements
        yield 'Centrelink' => [
            BankStatements::class,
            fn () => Person::factory()->has(Income::factory()->currentPaygEmployment())
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'bank_statement.centrelink',
        ];

        yield 'Unsecured loan' => [
            BankStatements::class,
            fn () => Person::factory()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'bank_statement.unsecured',
        ];

        // Proof of identity
        yield 'Drivers licence' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withoutDriversLicence()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.driversLicence',
        ];

        yield 'Passport' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withoutPassport()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.passport',
        ];

        yield 'Medicare' => [
            ProofOfIdentity::class,
            fn () => Person::factory()->withoutMedicare()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.medicare',
        ];

        yield 'Citizenship' => [
            ProofOfIdentity::class,
            fn () => Person::factory()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_identity.citizenship',
        ];

        // Proof of income
        yield 'PAYG income' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withCentrelinkIncome()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_income.payg',
        ];

        yield 'Rental income' => [
            ProofOfIncome::class,
            fn () => Person::factory()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'proof_of_income.rental',
        ];

        yield 'Individual tax return - Self-Employed Sole Trader' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedSoleTraderIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.individualTaxReturn',
        ];

        yield 'Individual tax return - Self-Employed Company' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedCompanyIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.individualTaxReturn',
        ];

        yield 'Individual tax return - Self-Employed Other' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedOtherIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.individualTaxReturn',
        ];

        yield 'Notice of assessment - Self-Employed Sole Trader' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedSoleTraderIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
        ];

        yield 'Notice of assessment - Self-Employed Company' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedCompanyIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
        ];

        yield 'Notice of assessment - Self-Employed Other' => [
            ProofOfIncome::class,
            fn () => Person::factory()->withSelfEmployedOtherIncome()
                ->for(Application::factory()->has(Loan::factory()->commercialEntity()))
                ->create(),
            'proof_of_income.noticeOfAssessment',
        ];

        yield 'Certified trust deed - primary person - individual trustee' => [
            ProofOfIncome::class,
            fn () => Person::factory()->primaryPerson()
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
            fn () => Person::factory()->primaryPerson()
                ->for(
                    Application::factory()
                        ->has(Loan::factory()->consumerCompany())
                        ->has(Calculation::factory())
                )
                ->create(),
            'proof_of_income.certifiedTrustDeed',
        ];
    }

    public function omissionAssetProvider(): iterable
    {
        yield 'Owner occupied' => [
            ProofOfProperty::class,
            fn () => Asset::factory()->bus()->create(),
            'proof_of_property.ratesNotice',
        ];
    }

    public function personRequirementCategoryProvider(): array
    {
        return [
            'Bank Statements' => [
                BankStatements::class,
                'Bank statements',
                'bank_statement',
                'person_:person_bank_statement',
            ],
            'Proof of Identity' => [
                ProofOfIdentity::class,
                'Proof of identity',
                'proof_of_identity',
                'person_:person_proof_of_identity',
            ],
            'Proof of Income' => [
                ProofOfIncome::class,
                'Proof of income',
                'proof_of_income',
                'person_:person_proof_of_income',
            ],
        ];
    }

    public function assetRequirementCategoryProvider(): array
    {
        return [
            'Proof of Property' => [
                ProofOfProperty::class,
                'Proof of property',
                'proof_of_property',
                'asset_:asset_proof_of_property',
            ],
        ];
    }
}
