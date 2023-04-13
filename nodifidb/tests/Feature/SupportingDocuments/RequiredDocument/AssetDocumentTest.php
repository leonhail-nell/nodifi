<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

/**
 * @group SupportingDocuments
 */
abstract class AssetDocumentTest extends RequiredDocumentTest
{
    /**
     * @test
     *
     * @dataProvider requirementProvider
     *
     * @param  callable(): \App\Models\Application\Asset  $owner
     */
    public function it_identifies_when_document_is_required(callable $owner, bool $expected)
    {
        $this->assertSame(
            $expected,
            static::$document::make($owner())->isRequired()
        );
    }
}
