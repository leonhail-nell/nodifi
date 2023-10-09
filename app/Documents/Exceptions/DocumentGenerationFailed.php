<?php

declare(strict_types=1);

namespace App\Documents\Exceptions;

use App\Models\Application as Models;
use Illuminate\Support\Str;
use RuntimeException;

final class DocumentGenerationFailed extends RuntimeException
{
    public static function noPartner(Models\Application $application): static
    {
        return new self("No partner for application {$application->guid}");
    }

    /**
     * @param  class-string<\App\Documents\Document\Document>  $document
     */
    public static function noDocument(string $document, Models\Application $application): static
    {
        $document = Str::of($document)->classBasename()->snake()->replace('_', ' ')->toString();

        return new self("There is no {$document} for application {$application->guid}");
    }

    public static function unableToUploadToBox(string $filename, int $destinationFolderId, string $error): static
    {
        return new self("Unable to upload content `{$filename}` to Box folder `{$destinationFolderId}`: {$error}");
    }
}
