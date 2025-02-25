<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Data\CreditPapers\SectionData;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Section extends Component
{
    public function __construct(
        private readonly SectionData $section,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.section', [
            'isEnabled' => $this->section->enabled,
            'hasPageBreak' => $this->section->pageBreak,
        ]);
    }
}
