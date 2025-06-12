<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\AccountSettings\Group\Enum\BrandLogoType;
use App\Models\Application\Group;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateGroupLogos
{
    public function __construct(private DeleteGroupLogo $deleteGroupLogo) {}

    public function __invoke(Group $group, ?UploadedFile $lightLogo, ?UploadedFile $darkLogo, ?UploadedFile $appIcon): bool
    {
        if (isset($lightLogo)) {
            $this->deleteGroupLogo->__invoke($group, BrandLogoType::LargeLight);

            if ($result = $this->storeLogo($group->slug, $lightLogo)) {
                $group->settings->theme->largeLightLogo = $result;
            }
        }

        if (isset($darkLogo)) {
            $this->deleteGroupLogo->__invoke($group, BrandLogoType::LargeDark);

            if ($result = $this->storeLogo($group->slug, $darkLogo)) {
                $group->settings->theme->largeDarkLogo = $result;
            }
        }

        if (isset($appIcon)) {
            $this->deleteGroupLogo->__invoke($group, BrandLogoType::SmallLight);

            if ($result = $this->storeLogo($group->slug, $appIcon)) {
                $group->settings->theme->smallLightLogo = $result;
            }
        }

        return $group->save();
    }

    protected function storeLogo(?string $slug, UploadedFile $logo): string|false
    {
        if (is_null($slug)) {
            return false;
        }

        return Storage::putFile("groups/{$slug}/logos", $logo, ['visibility' => 'public']);
    }
}
