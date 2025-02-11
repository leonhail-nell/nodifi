<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\ProofOfIdentity\MedicareCard;
use PHPUnit\Framework\Attributes\Group;

#[Group('SupportingDocuments')]
class MedicareCardTest extends IndividualDocumentTest
{
    protected static string $document = MedicareCard::class;

    public static function requirementProvider(): array
    {
        return [
            'Required' => [
                fn () => Person::factory()->withMedicare()->make(),
                true,
            ],
            'Not required' => [
                fn () => Person::factory()->withoutMedicare()->make(),
                false,
            ],
        ];
    }
}
