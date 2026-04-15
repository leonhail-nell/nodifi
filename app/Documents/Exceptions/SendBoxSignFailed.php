<?php

declare(strict_types=1);

namespace App\Documents\Exceptions;

use App\Models\Application as Models;
use RuntimeException;

final class SendBoxSignFailed extends RuntimeException
{
    public static function noBoxFolder(Models\Application $application): static
    {
        return new self("No associated box folder for application `{$application->guid}`");
    }

    public static function noOwner(Models\Application $application): static
    {
        return new self("No owner for application `{$application->guid}`");
    }

    public static function noDocument(Models\Application $application): static
    {
        return new self("No file uploaded for application `{$application->guid}`");
    }

    public static function noRecipients(Models\Application $application): static
    {
        return new self("No recipients for application `{$application->guid}`");
    }

    public static function noSignRequest(Models\Application $application): static
    {
        return new self("No sign request for application `{$application->guid}`");
    }
}
