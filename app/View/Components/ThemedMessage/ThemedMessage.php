<?php

declare(strict_types=1);

namespace App\View\Components\ThemedMessage;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ThemedMessage extends Component
{
    public function __construct(
        public ?string $logo,
        public string $primaryColour,
        public string $accentColour,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.themed-message.themed-message');
    }
}
