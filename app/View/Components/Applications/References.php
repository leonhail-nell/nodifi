<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Models\Application\Application;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class References extends Component
{
    public function __construct(private Application $application) {}

    public function render(): View|Closure|string
    {
        return view('components.applications.references', [
            'references' => $this->application->references,
        ]);
    }
}
