<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\ProofOfIdentity\DriversLicence;
use PHPUnit\Framework\Attributes\Group;

#[Group('SupportingDocuments')]
class DriversLicenceTest extends IndividualDocumentTest
{
    protected static string $document = DriversLicence::class;

    public static function requirementProvider(): array
    {
        return [
            'Required' => [
                fn () => Person::factory()->withDriversLicence()->make(),
                true,
            ],
            'Not required' => [
                fn () => Person::factory()->withoutDriversLicence()->make(),
                false,
            ],
        ];
    }
}
