<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome\PaygPayslip;

/**
 * @group SupportingDocuments
 */
class PaygPayslipTest extends IndividualDocumentTest
{
    protected static string $document = PaygPayslip::class;

    public static function requirementProvider(): array
    {
        return [
            'Required' => [
                fn () => Person::factory()->withPaygIncome()->create(),
                true,
            ],
            'Not required' => [
                fn () => Person::factory()->withCentrelinkIncome()->create(),
                false,
            ],
        ];
    }
}
