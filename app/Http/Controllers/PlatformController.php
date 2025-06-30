<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Attributes\Context;
use App\Models\Application\Platform;

final class PlatformController
{
    public function __invoke(#[Context('platform')] ?Platform $platform)
    {
        return match (true) {
            $platform?->isNodifi() => view('nodifi'),
            $platform?->isAfx() => view('afx'),
            $platform?->isIntroducer() => view('introducer-portal'),
            default => abort(404),
        };
    }
}
