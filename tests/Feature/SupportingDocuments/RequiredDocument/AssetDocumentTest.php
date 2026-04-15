<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Asset;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[Group('SupportingDocuments')]
abstract class AssetDocumentTest extends RequiredDocumentTest
{
    /**
     * @param  callable(): Asset  $owner
     */
    #[DataProvider('requirementProvider')]
    #[Test]
    public function it_identifies_when_document_is_required(callable $owner, bool $expected): void
    {
        $this->assertSame(
            $expected,
            static::$document::make($owner())->isRequired()
        );
    }
}
