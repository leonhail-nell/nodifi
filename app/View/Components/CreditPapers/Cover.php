<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Documents\Concerns\RendersImages;
use App\Models\Application\CreditPaper;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Cover extends Component
{
    use GeneratesPdfUrl, RendersImages;

    public function __construct(
        private readonly CreditPaper $creditPaper,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.cover', [
            'colour' => $this->creditPaper->report_data->coverPage->colour,
            'logoUri' => $this->groupDocumentLogoUrl($this->creditPaper->application->group),
            'title' => $this->creditPaper->report_data->coverPage->title,
            'subtitle' => $this->creditPaper->report_data->coverPage->subtitle,
        ]);
    }
}
