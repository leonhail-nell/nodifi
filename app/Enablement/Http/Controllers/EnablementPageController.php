<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Concerns\GeneratesTokens;
use Inertia\Inertia;

class EnablementPageController
{
    use GeneratesTokens;

    public function __invoke()
    {
        return Inertia::render('EnablementPage', [
            ...$this->generateStatelessTokenForInertia(),
        ]);
    }
}
