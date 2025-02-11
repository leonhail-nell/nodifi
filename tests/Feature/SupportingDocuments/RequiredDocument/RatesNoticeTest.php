<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Asset;
use App\SupportingDocuments\RequiredDocument\ProofOfProperty\RatesNotice;
use PHPUnit\Framework\Attributes\Group;

#[Group('SupportingDocuments')]
class RatesNoticeTest extends AssetDocumentTest
{
    protected static string $document = RatesNotice::class;

    public static function requirementProvider(): array
    {
        return [
            'Required - Owner Occupied' => [
                fn () => Asset::factory()->ownerOccupied()->make(),
                true,
            ],
            'Required - Investment Property' => [
                fn () => Asset::factory()->investmentProperty()->make(),
                true,
            ],
            'Not required' => [
                fn () => Asset::factory()->personalAccount()->make(),
                false,
            ],
        ];
    }
}
