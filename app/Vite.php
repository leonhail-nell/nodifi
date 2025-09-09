<?php

declare(strict_types=1);

namespace App;

use Illuminate\Foundation\Vite as BaseVite;

class Vite extends BaseVite
{
    protected function assetPath($path, $secure = null)
    {
        return asset($path);
    }
}
