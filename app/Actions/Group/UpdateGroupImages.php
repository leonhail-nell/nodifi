<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\AccountSettings\Group\Enum\BrandImageType;
use App\Models\Application\Group;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateGroupImages
{
    public function __construct(private DeleteGroupImage $deleteGroupImage) {}

    public function __invoke(Group $group, ?UploadedFile $lightLogo, ?UploadedFile $darkLogo, ?UploadedFile $appIcon, ?UploadedFile $introducerPortalHeroImage): bool
    {
        if (isset($lightLogo)) {
            $this->deleteGroupImage->__invoke($group, BrandImageType::LargeLight);

            if ($result = $this->storeImage($group->slug, $lightLogo)) {
                $group->settings->theme->largeLightLogo = $result;
            }
        }

        if (isset($darkLogo)) {
            $this->deleteGroupImage->__invoke($group, BrandImageType::LargeDark);

            if ($result = $this->storeImage($group->slug, $darkLogo)) {
                $group->settings->theme->largeDarkLogo = $result;
            }
        }

        if (isset($appIcon)) {
            $this->deleteGroupImage->__invoke($group, BrandImageType::SmallLight);

            if ($result = $this->storeImage($group->slug, $appIcon)) {
                $group->settings->theme->smallLightLogo = $result;
            }
        }

        if (isset($introducerPortalHeroImage)) {
            $this->deleteGroupImage->__invoke($group, BrandImageType::IntroducerPortalHero);

            if ($result = $this->storeImage($group->slug, $introducerPortalHeroImage)) {
                $group->settings->theme->introducerPortalHeroImage = $result;
            }
        }

        return $group->save();
    }

    protected function storeImage(?string $slug, UploadedFile $logo): string|false
    {
        if (is_null($slug)) {
            return false;
        }

        return Storage::putFile("groups/{$slug}/logos", $logo, ['visibility' => 'public']);
    }
}
