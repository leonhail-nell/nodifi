<?php

declare(strict_types=1);

namespace App\Actions\Group;

use App\AccountSettings\Group\Enum\BrandImageType;
use App\Models\Application\Group;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateGroupLogo
{
    public function __construct(private DeleteGroupImage $deleteGroupImage) {}

    public function __invoke(UploadedFile $logo, Group $group): string|false
    {
        if (! is_null($group->settings?->theme->logoPath)) {
            $this->deleteGroupImage->__invoke($group, BrandImageType::Crm);
        }

        if ($result = $this->storeLogo($group->slug, $logo)) {
            $group->settings->theme->logoPath = $result;
            $group->save();
        }

        return $result;
    }

    protected function storeLogo(string $slug, UploadedFile $logo): string|false
    {
        return Storage::putFileAs("groups/{$slug}/logos", $logo, $logo->getFilename(), ['visibility' => 'public']);
    }
}
