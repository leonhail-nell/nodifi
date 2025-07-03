<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\AccountSettings\Group\Enum\BrandImageType;
use App\Models\Application\Group;
use Illuminate\Support\Facades\Storage;

class DeleteGroupImage
{
    public function __invoke(Group $group, BrandImageType $type): bool
    {
        $logoProperty = $this->getImageProperty($type);

        if (is_null($path = $group->settings->theme->{$logoProperty})) {
            return true;
        }

        $result = Storage::delete($path);

        if ($result) {
            $group->settings->theme->{$logoProperty} = null;
            $group->save();
        }

        return $result;
    }

    private function getImageProperty(BrandImageType $type): string
    {
        return match ($type) {
            BrandImageType::LargeLight => 'largeLightLogo',
            BrandImageType::LargeDark => 'largeDarkLogo',
            BrandImageType::SmallLight => 'smallLightLogo',
            BrandImageType::Crm => 'logoPath',
            BrandImageType::IntroducerPortalHero => 'introducerPortalHeroImage',
        };
    }
}
