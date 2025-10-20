<?php

declare(strict_types=1);

namespace App\Documents\Concerns;

use App\Models\Application\Application;
use App\Models\Application\Group;
use Illuminate\Support\Facades\Storage;

trait RendersImages
{
    protected static function applicationLogoUrl(?Application $application): string
    {
        return self::groupLogoUrl($application?->group);
    }

    protected static function groupLogoUrl(?Group $group): string
    {
        $uri = $group
            ?->settings
            ?->theme
            ?->logoPath;

        return filled($uri)
            ? Storage::url($uri)
            : '';
    }

    protected static function groupDocumentLogoUrl(?Group $group): string
    {
        $uri = $group
            ?->settings
            ?->theme
            ?->largeDarkLogo;

        return filled($uri)
            ? Storage::url($uri)
            : self::groupLogoUrl($group);
    }
}
