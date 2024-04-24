<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class Chart extends Component
{
    public function __construct(
        private Collection $data,
        private Collection $labels,
        private bool $formatAsPercentage = false,
    ) {
    }

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.chart', [
            'id' => 'chart-'.uniqid(),
            'series' => $this->data,
            'category' => $this->labels,
            'formatAsPercentage' => $this->formatAsPercentage,
        ]);
    }
}
