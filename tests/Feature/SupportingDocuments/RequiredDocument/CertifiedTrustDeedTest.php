<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Application;
use App\Models\Application\Calculation;
use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome\CertifiedTrustDeed;
use PHPUnit\Framework\Attributes\Group;

#[Group('SupportingDocuments')]
class CertifiedTrustDeedTest extends IndividualDocumentTest
{
    protected static string $document = CertifiedTrustDeed::class;

    public static function requirementProvider(): array
    {
        return [
            'Required - Self-Employed - Company' => [
                fn () => Person::factory()->withSelfEmployedCompanyIncome()
                    ->for(
                        Application::factory()
                            ->has(Calculation::factory()->commercialTrustCompanyTrustee())
                    )->create(),
                true,
            ],
            'Required - Self-Employed - Sole Trader' => [
                fn () => Person::factory()->withSelfEmployedCompanyIncome()
                    ->for(
                        Application::factory()
                            ->has(Calculation::factory()->commercialTrustIndividualTrustee())
                    )->create(),
                true,
            ],
            'Required - Self-Employed - Other' => [
                fn () => Person::factory()->withSelfEmployedCompanyIncome()
                    ->for(
                        Application::factory()
                            ->has(Calculation::factory()->commercialTrustIndividualTrustee())
                    )->create(),
                true,
            ],
            'Not required' => [
                fn () => Person::factory()->for(Application::factory()->has(Calculation::factory()))->create(),
                false,
            ],
        ];
    }
}
