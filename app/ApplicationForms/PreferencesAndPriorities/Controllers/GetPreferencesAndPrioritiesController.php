<?php

declare(strict_types=1);

namespace App\ApplicationForms\PreferencesAndPriorities\Controllers;

use App\ApplicationForms\PreferencesAndPriorities\Data\Responses\PreferencesAndPrioritiesData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetPreferencesAndPrioritiesController
{
    #[Operation('Get Preferences and Priorities')]
    #[Tag(ApiGroup::ApplicationFormsPreferencesAndPriorities->value)]
    #[Response(PreferencesAndPrioritiesData::class)]
    public function __invoke(Application $application)
    {
        return PreferencesAndPrioritiesData::fromApplication($application);
    }
}
