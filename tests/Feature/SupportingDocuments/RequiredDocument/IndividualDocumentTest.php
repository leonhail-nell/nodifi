<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Person;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

#[Group('SupportingDocuments')]
abstract class IndividualDocumentTest extends RequiredDocumentTest
{
    /**
     * @param  callable(): Person  $owner
     */
    #[DataProvider('requirementProvider')]
    #[Test]
    public function it_identifies_when_document_is_required(callable $owner, bool $expected): void
    {
        $this->assertSame(
            $expected,
            static::$document::make($person = $owner(), primaryPerson: $person)->isRequired()
        );
    }
}
