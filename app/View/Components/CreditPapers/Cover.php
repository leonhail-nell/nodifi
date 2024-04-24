<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Models\Application\CreditPaper;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use App\Nodifi\Support\PartTree\PartTree;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Cover extends Component
{
    use GeneratesPdfUrl;

    public function __construct(
        private CreditPaper $creditPaper,
        private PartTree $partTree,
        private string $backgroundColour = '',
    ) {
    }

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.cover', [
            'logoUri' => $this->creditPaper->application->group->settings->theme->logoPath ?? ''
                ? static::fileUrl($this->creditPaper->application->group->settings->theme->logoPath)
                : '',
            'colour' => $this->backgroundColour,
            'name' => $this->partTree->primaryBorrower()?->name ?: 'Business',
        ]);
    }
}
