<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\AccountSettings\Group\Enum\BrandLogoType;
use App\Models\Application\Group;
use Illuminate\Support\Facades\Storage;

class DeleteGroupLogo
{
    public function __invoke(Group $group, BrandLogoType $type): bool
    {
        $logoProperty = $this->getLogoProperty($type);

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

    private function getLogoProperty(BrandLogoType $type): string
    {
        return match ($type) {
            BrandLogoType::LargeLight => 'largeLightLogo',
            BrandLogoType::LargeDark => 'largeDarkLogo',
            BrandLogoType::SmallLight => 'smallLightLogo',
            BrandLogoType::Crm => 'logoPath',
        };
    }
}
