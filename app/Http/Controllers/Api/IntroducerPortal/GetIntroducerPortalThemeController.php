<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\IntroducerPortal;

use App\AccountSettings\Group\Http\Responses\GroupThemeData;
use App\Attributes\Context;
use App\Models\Application\Group;

class GetIntroducerPortalThemeController
{
    public function __invoke(
        #[Context('platform-group')] ?Group $group,
    ): GroupThemeData {
        throw_if(is_null($group), 'No group found for the introducer portal.');

        return GroupThemeData::fromGroup($group);
    }
}
