<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Models\Application\Application;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

class GroupDetails extends Component
{
    public function __construct(
        private Application $application,
    ) {}

    public function render(): View|Closure|string
    {
        $broker = $this->application->owner;
        $group = $this->application->group;

        return view('components.applications.group-details', [
            'name' => $group?->name ?: 'Unnamed Group',
            'abn' => $group?->abn ?: '',
            'phone' => $group?->phone ?: '',
            'address' => Str::of(collect([$group?->address, $group?->formatAddressLocality()])->join(' '))
                ->squish()
                ->value() ?: '',
            'brokerName' => $broker?->name ?: '',
            'brokerPhone' => $broker?->phone ?: '',
            'brokerEmail' => $broker?->email ?: '',
        ]);
    }
}
