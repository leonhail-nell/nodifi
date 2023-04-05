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
     */
    public function it_returns_keys_when_documents_are_required(
        callable $person,
        string $responseKey,
        string $languageKey
    ) {
        tap(BankStatements::make($person()), function (Requirement $requirement) use ($responseKey, $languageKey) {
            $this->assertTrue($requirement->requirements()->has($responseKey));

            $this->assertSame(__($languageKey), $requirement->toArray()['requirements'][$responseKey]);
        });
    }

    /**
     *  @test
     *
     *  @dataProvider omissionProvider
     */
    public function it_omits_keys_when_documents_are_not_required(
        callable $person,
        string $responseKey
    ) {
        tap(BankStatements::make($person()), function (Requirement $requirement) use ($responseKey) {
            $this->assertFalse($requirement->requirements()->has($responseKey));

            $this->assertArrayNotHasKey($responseKey, $requirement->toArray()['requirements']);
        });
    }

    public function requiredProvider(): iterable
    {
        yield 'Centrelink' => [
            fn () => Person::factory()->withCentrelinkIncome()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'Centrelink Statements',
            'supportingDocuments.description.statement.centrelink',
        ];

        yield 'Unsecured loan' => [
            fn () => Person::factory()
                ->for(Application::factory()->has(Loan::factory()->unsecured()))
                ->create(),
            'unsecured',
            'supportingDocuments.description.statement.unsecuredLoan',
        ];
    }

    public function omissionProvider(): iterable
    {
        yield 'Centrelink' => [
            fn () => Person::factory()->has(Income::factory()->currentPaygEmployment())
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'Centrelink Statements',
        ];

        yield 'Unsecured loan' => [
            fn () => Person::factory()
                ->for(Application::factory()->has(Loan::factory()))
                ->create(),
            'unsecured',

    public function requirementCategoryProvider(): array
    {
        return [
            'Bank Statements' => [BankStatements::class, 'bank_statement'],
            'Proof of Identity' => [ProofOfIdentity::class, 'proof_of_identity'],
        ];
    }
}
