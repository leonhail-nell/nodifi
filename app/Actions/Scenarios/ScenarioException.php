<?php

declare(strict_types=1);

namespace App\Actions\Scenarios;

use App\Models\Application\Application;
use Exception;

final class ScenarioException extends Exception
{
    public static function hasNoLead(Application $scenario): self
    {
        return new self(sprintf('Scenario %s has no lead.', $scenario->guid), 1);
    }
}
