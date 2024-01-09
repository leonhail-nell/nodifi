<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\ProofOfIdentity\VevoVisaDocumentation;

/**
 * @group SupportingDocuments
 */
class VevoVisaDocumentationTest extends IndividualDocumentTest
{
    protected static string $document = VevoVisaDocumentation::class;

    public static function requirementProvider(): array
    {
        return [
            'Required' => [
                fn () => Person::factory()->otherCitizenship()->make(),
                true,
            ],
            'Not required' => [
                fn () => Person::factory()->make(),
                false,
            ],
        ];
    }
}
