<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument;
use RuntimeException;
use Tests\TenantedTestCase;

abstract class RequiredDocumentTest extends TenantedTestCase
{
    /** @var class-string<RequiredDocument> */
    protected static string $document;

    public static function setUpBeforeClass(): void
    {
        if (! isset(static::$document)) {
            throw new RuntimeException('You must set set the `static::$document` for this test class.');
        }
    }

    /**
     * @return array<string, array<callable(): Person|Asset, bool>>
     */
    abstract public static function requirementProvider(): array;

    abstract public function it_identifies_when_document_is_required(callable $owner, bool $expected);
}
