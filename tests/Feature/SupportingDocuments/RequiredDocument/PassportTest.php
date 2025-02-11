<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\ProofOfIdentity\Passport;
use PHPUnit\Framework\Attributes\Group;

#[Group('SupportingDocuments')]
class PassportTest extends IndividualDocumentTest
{
    protected static string $document = Passport::class;

    public static function requirementProvider(): array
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
