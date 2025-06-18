<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\IntroducerPortal;

use App\AccountSettings\Group\Http\Responses\GroupThemeData;
use Illuminate\Support\Facades\Context;
use RuntimeException;

class GetIntroducerPortalThemeController
{
    public function __invoke(): GroupThemeData
    {
        throw_unless(
            $group = Context::get('platform-domain')?->load('group')->group,
            new RuntimeException('No group found for the introducer portal.'),
        );

        return GroupThemeData::fromGroup($group);
    }
}
