<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

/**
 * @group SupportingDocuments
 */
abstract class IndividualDocumentTest extends RequiredDocumentTest
{
    /**
     * @test
     *
     * @dataProvider requirementProvider
     *
     * @param  callable(): \App\Models\Application\Person  $owner
     */
    public function it_identifies_when_document_is_required(callable $owner, bool $expected)
    {
        $this->assertSame(
            $expected,
            static::$document::make($person = $owner(), primaryPerson: $person)->isRequired()
        );
    }
}
