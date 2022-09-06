<?php

namespace App\Support\Linting;

use App\Support\Linting\Linters\NoArtisanConfigCacheCall;
use App\Support\Linting\Linters\NoArtisanConfigClearCall;
use Tighten\TLint\Presets\PresetInterface;

class Preset implements PresetInterface
{
    public function getLinters() : array
    {
        return [
            NoArtisanConfigClearCall::class,
            NoArtisanConfigCacheCall::class,
        ];
    }

    public function getFormatters() : array
    {
        return [];
    }
}
