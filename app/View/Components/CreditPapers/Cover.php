<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Models\Application\CreditPaper;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Cover extends Component
{
    use GeneratesPdfUrl;

    public function __construct(
        private readonly CreditPaper $creditPaper,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.cover', [
            'colour' => $this->creditPaper->report_data->coverPage?->colour,
            'logoUri' => $this->creditPaper->application->group->settings->theme->logoPath ?? ''
                ? static::fileUrl($this->creditPaper->application->group->settings->theme->logoPath)
                : '',
            'title' => $this->creditPaper->report_data->coverPage?->title,
            'subtitle' => $this->creditPaper->report_data->coverPage?->subtitle,
        ]);
    }
}
