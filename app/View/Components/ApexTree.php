<?php

declare(strict_types=1);

namespace App\View\Components;

use App\View\Components\ApexTree\Node;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;

class ApexTree extends Component
{
    public function __construct(
        private readonly Node $data,
    ) {
    }

    public function render(): View|Closure|string
    {
        $dataSerialized = json_encode($this->data);

        return view('components.apex-tree', [
            'data' => new HtmlString($dataSerialized),
        ]);
    }
}
