<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\ProofOfIdentity\Passport;

/**
 * @group SupportingDocuments
 */
class PassportTest extends IndividualDocumentTest
{
    protected static string $document = Passport::class;

    public function requirementProvider(): array
    {
        return [
            'Required' => [
                fn () => Person::factory()->withPassport()->make(),
                true,
            ],
            'Not required' => [
                fn () => Person::factory()->withoutPassport()->make(),
                false,
            ],
        ];
    }
}
