<?php

namespace Tests\Feature\SupportingDocuments;

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\SupportingDocuments\Requirement;
use App\SupportingDocuments\Requirements\BankStatements;
use Tests\TenantedTestCase;

class RequirementTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider requirementCategoryProvider
     *
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    public function it_sets_correct_requirement_category(
        string $requirement,
        string $category
    ) {
        $person = Person::factory()
            ->for(Application::factory()->has(Loan::factory()))
            ->create();

        $this->assertSame($category, $requirement::make($person)->category());
    }

    /**
     * @test
     *
     * @dataProvider requiredProvider
     *
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    public function it_returns_keys_when_documents_are_required(
        string $requirement,
        callable $person,
        string $languageKey
    ) {
        tap($requirement::make($person()), function (Requirement $requirement) use ($languageKey) {
            $label = __("supportingDocuments.label.{$languageKey}");

            $this->assertTrue($requirement->requirements()->has($label));

            $this->assertSame(
                __("supportingDocuments.description.{$languageKey}"),
                $requirement->toArray()['requirements'][$label]
            );
        });
    }

    /**
     *  @test
     *
     *  @dataProvider omissionProvider
     *
     * @param  class-string<\App\SupportingDocuments\Requirement>  $requirement
     */
    public function it_omits_keys_when_documents_are_not_required(
        string $requirement,
        callable $person,
        string $languageKey
    ) {
        $label = __("supportingDocuments.label.{$languageKey}");

        tap($requirement::make($person()), function (Requirement $requirement) use ($label) {
            $this->assertFalse($requirement->requirements()->has($label));

            $this->assertArrayNotHasKey($label, $requirement->toArray()['requirements']);
        });
    }

    public function requiredProvider(): iterable
    {
        // Bank statements
        yield 'Centrelink' => [
            BankStatements::class,
            fn () => Person::factory()->withCentrelinkIncome()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'bank_statement.centrelink',
        ];

        yield 'Unsecured loan' => [
            BankStatements::class,
            fn () => Person::factory()
                ->for(Application::factory()->has(Loan::factory()->unsecured()))
                ->create(),
            'bank_statement.unsecuredLoan',
        ];
    }

    public function omissionProvider(): iterable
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
    }

    public function requirementCategoryProvider(): array
    {
        return [
            'Bank Statements' => [BankStatements::class, 'bank_statement'],
            'Proof of Identity' => [ProofOfIdentity::class, 'proof_of_identity'],
        ];
    }
}
