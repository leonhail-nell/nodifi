<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome\RentalIncome;
use PHPUnit\Framework\Attributes\Group;

#[Group('SupportingDocuments')]
class RentalIncomeTest extends IndividualDocumentTest
{
    protected static string $document = RentalIncome::class;

    public static function requirementProvider(): array
    {
        return [
            'Required' => [
                fn () => Person::factory()->withRentalIncome()->create(),
                true,
            ],
            'Not required' => [
                fn () => Person::factory()->withPaygIncome()->create(),
                false,
            ],
        ];
    }
}
