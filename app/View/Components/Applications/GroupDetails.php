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
            'abn' => $group?->abn ?: 'No ABN Provided',
            'phone' => $group?->phone ?: 'No Phone Provided',
            'address' => Str::of(collect([$group?->address, $group?->formatAddressLocality()])->join(' '))
                ->squish()
                ->value() ?: 'No Address Provided',
            'brokerName' => $broker?->name ?: 'No Name Provided',
            'brokerPhone' => $broker?->phone ?: 'No Phone Provided',
            'brokerEmail' => $broker?->email ?: 'No Email Provided',
        ]);
    }
}
