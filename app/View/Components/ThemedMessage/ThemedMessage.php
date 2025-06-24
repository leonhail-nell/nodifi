<?php

declare(strict_types=1);

namespace App\View\Components\ThemedMessage;

use App\Actions\Notifications\ResolveNotificationThemeAction;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ThemedMessage extends Component
{
    public ?string $logo;

    public string $primaryColour;

    public string $accentColour;

    public function __construct(ResolveNotificationThemeAction $resolveNotificationTheme)
    {
        $theme = $resolveNotificationTheme->__invoke();

        $this->logo = $theme->logo;
        $this->primaryColour = $theme->primaryColour;
        $this->accentColour = $theme->accentColour;
    }

    public function render(): View|Closure|string
    {
        return view('components.themed-message.themed-message');
    }
}
