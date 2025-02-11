<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome\IndividualTaxReturn;
use PHPUnit\Framework\Attributes\Group;

#[Group('SupportingDocuments')]
class IndividualTaxReturnTest extends IndividualDocumentTest
{
    protected static string $document = IndividualTaxReturn::class;

    public static function requirementProvider(): array
    {
        return [
            'Required - Sole Trader' => [
                fn () => Person::factory()
                    ->withSelfEmployedSoleTraderIncome()
                    ->for(
                        Application::factory()->has(Loan::factory()->consumerIndividual())
                    )
                    ->create(),
                true,
            ],
            'Required - Self-Employed Company' => [
                fn () => Person::factory()
                    ->withSelfEmployedCompanyIncome()
                    ->for(
                        Application::factory()->has(Loan::factory()->consumerIndividual())
                    )
                    ->create(),
                true,
            ],
            'Required - Self-Employed Other' => [
                fn () => Person::factory()
                    ->withSelfEmployedOtherIncome()
                    ->for(
                        Application::factory()->has(Loan::factory()->consumerIndividual())
                    )
                    ->create(),
                true,
            ],
            'Not Required - Sole Trader' => [
                fn () => Person::factory()
                    ->withSelfEmployedSoleTraderIncome()
                    ->for(
                        Application::factory()->has(Loan::factory()->commercialSoleTrader())
                    )
                    ->create(),
                false,
            ],
            'Not Required - Self-Employed Company' => [
                fn () => Person::factory()
                    ->withSelfEmployedCompanyIncome()
                    ->for(
                        Application::factory()->has(Loan::factory()->commercialEntity())
                    )
                    ->create(),
                false,
            ],
            'Not Required - Self-Employed Other' => [
                fn () => Person::factory()
                    ->withSelfEmployedOtherIncome()
                    ->for(
                        Application::factory()->has(Loan::factory()->commercialIndividualTrust())
                    )
                    ->create(),
                false,
            ],
            'Not required' => [
                fn () => Person::factory()
                    ->withPaygIncome()
                    ->for(Application::factory()->has(Loan::factory()->commercialTrust()))
                    ->create(),
                false,
            ],
        ];
    }
}
