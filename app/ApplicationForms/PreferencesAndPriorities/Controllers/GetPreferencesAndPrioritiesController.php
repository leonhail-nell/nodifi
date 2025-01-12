<?php

declare(strict_types=1);

namespace App\ApplicationForms\PreferencesAndPriorities\Controllers;

use App\ApplicationForms\PreferencesAndPriorities\Data\Responses\PreferencesAndPrioritiesData;
use App\Models\Application\Application;

class GetPreferencesAndPrioritiesController
{
    public function __invoke(Application $application)
    {
        return PreferencesAndPrioritiesData::fromApplication($application);
    }
}
