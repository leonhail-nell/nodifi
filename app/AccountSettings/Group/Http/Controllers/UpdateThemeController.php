<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Controllers;

use App\AccountSettings\Group\Http\Requests\UpdateGroupThemeRequest;
use App\AccountSettings\Group\Http\Responses\GroupThemeData;
use App\Actions\Group\UpdateGroupImages;
use App\Actions\Group\UpdateGroupTheme;
use App\Enums\BrandLogoPreference;
use App\Exceptions\UserException;
use App\User;
use Gate;

class UpdateThemeController
{
    public function __invoke(
        UpdateGroupThemeRequest $request,
        UpdateGroupTheme $updateGroupTheme,
        UpdateGroupImages $updateGroupImages,
    ) {
        /** @var User $user */
        $user = $request->user();

        throw_if(
            is_null($defaultGroup = $user->defaultGroup),
            UserException::hasNoDefaultGroup($user)
        );

        Gate::authorize('update', $defaultGroup);

        $updateGroupTheme->__invoke(
            group: $defaultGroup,
            primaryColour: $request->input('primaryColour'),
            secondaryColour: $request->input('secondaryColour'),
            tertiaryColour: $request->input('tertiaryColour'),
            sidebarColour: $request->input('sidebar.main'),
            sidebarTextColour: $request->input('sidebar.contrastText'),
            sidebarContrastColour: $request->input('sidebar.contrast'),
            sidebarLogoPreference: BrandLogoPreference::tryFromNull($request->input('sidebar.logoPreference'))
        );

        $updateGroupImages->__invoke(
            group: $defaultGroup,
            lightLogo: $request->validated('lightLogo'),
            darkLogo: $request->validated('darkLogo'),
            appIcon: $request->validated('appIcon'),
            introducerPortalHeroImage: $request->validated('introducerPortalHeroImage'),
        );

        return GroupThemeData::fromGroup($defaultGroup);
    }
}
