<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Models\Application\Application;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;

class LenderNotes extends Component
{
    public function __construct(
        private Application $application,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.applications.lender-notes', [
            'notes' => new HtmlString($this->application->loan?->submission_comments ?: '-'),
        ]);
    }
}
