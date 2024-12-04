<?php

declare(strict_types=1);

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Header extends Component
{
    public function __construct(
        private string $title,
        private string $logo,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.header', [
            'title' => $this->title,
            'logo' => $this->logo,
        ]);
    }
}
