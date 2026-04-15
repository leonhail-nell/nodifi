<?php

declare(strict_types=1);

namespace App\Documents\Exceptions;

use App\Documents\Document\Document;
use App\Models\Application as Models;
use Illuminate\Support\Str;
use RuntimeException;

final class DocumentGenerationFailed extends RuntimeException
{
    public const NO_PARTNER = 1;

    public const NO_DOCUMENT = 2;

    public const UNABLE_TO_UPLOAD_TO_BOX = 3;

    public const TEMPLATE_DOES_NOT_EXIST = 4;

    public const FILE_CANT_BE_CREATED = 5;

    public const FILE_CANT_BE_READ = 6;

    public const NO_DOCUMENT_GENERATED = 7;

    public const NO_LICENSEE = 8;

    public const NO_ACCOUNT = 9;

    public const MISSING_DATA = 10;

    public static function noAccount(Models\Application $application): static
    {
        return new self("No account for application {$application->guid}", self::NO_ACCOUNT);
    }

    public static function noPartner(Models\Application $application): static
    {
        return new self("No partner for application {$application->guid}", self::NO_PARTNER);
    }

    public static function noLicensee(Models\Application $application): static
    {
        return new self("No licensee for application {$application->guid}", self::NO_LICENSEE);
    }

    public static function noApplication(): static
    {
        return new self('No related application for document generation', self::FILE_CANT_BE_CREATED);
    }

    /**
     * @param  class-string<Document>  $document
     */
    public static function noDocument(string $document, Models\Application $application): static
    {
        $document = Str::of($document)->classBasename()->snake()->replace('_', ' ')->toString();

        return new self("There is no {$document} for application {$application->guid}", static::NO_DOCUMENT);
    }

    public static function unableToUploadToBox(string $filename, int $destinationFolderId, string $error): static
    {
        return new self("Unable to upload content `{$filename}` to Box folder `{$destinationFolderId}`: {$error}", static::UNABLE_TO_UPLOAD_TO_BOX);
    }

    public static function templateDoesNotExist(string $document, string $template): self
    {
        return new static(
            sprintf(
                'Cannot generate document "%s" as a template for it does not exist. Expected template "%s".',
                $document,
                $template
            ),
            static::TEMPLATE_DOES_NOT_EXIST
        );
    }

    public static function fileCouldNotBeCreated(): self
    {
        return new static(
            'A file could not be created during the document generation process.',
            static::FILE_CANT_BE_CREATED
        );
    }

    public static function fileCouldNotBeRead(): self
    {
        return new static(
            'A file could not be read during the document generation process.',
            static::FILE_CANT_BE_READ
        );
    }

    public static function noDocumentGenerated(): self
    {
        return new static('A document has not been generated.', static::NO_DOCUMENT_GENERATED);
    }

    /**
     * @param  class-string  $document
     */
    public static function missingData(string $document, string $message): self
    {
        return new static(
            "The document {$document} could not be generated as it is missing data: {$message}",
            static::MISSING_DATA
        );
    }
}
