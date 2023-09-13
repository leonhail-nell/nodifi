<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Models\Application\Application;
use Exception;

final class ApplicationException extends Exception
{
    public static function cannotArchiveScenario(Application $application): self
    {
        return new self(sprintf('Cannot archive application %s as it is a scenario.', $application->guid), 1);
    }

    public static function alreadyArchived(Application $application): self
    {
        return new self(sprintf('Cannot archive application %s as it is already archived.', $application->guid), 2);
    }
}
