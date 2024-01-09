<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use RuntimeException;
use Tests\TenantedTestCase;

abstract class RequiredDocumentTest extends TenantedTestCase
{
    /** @var class-string<\App\SupportingDocuments\RequiredDocument> */
    protected static string $document;

    /**
     * @return array<string, array<callable(): \App\Models\Application\Person|\App\Models\Application\Asset, bool>>
     */
    abstract public static function requirementProvider(): array;

    public static function setUpBeforeClass(): void
    {
        if (! isset(static::$document)) {
            throw new RuntimeException('You must set set the `static::$document` for this test class.');
        }
    }

    abstract public function it_identifies_when_document_is_required(callable $owner, bool $expected);
}
