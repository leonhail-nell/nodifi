<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Models\Application\CreditPaper;
use App\View\Components\CreditPapers\Concerns\InteractsWithCreditPaperReports;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

final class Formulas extends Component
{
    use InteractsWithCreditPaperReports;

    /**
     * @param  \Illuminate\Support\Collection<\App\Models\Application\Formula>  $formulas
     */
    public function __construct(
        private readonly CreditPaper $creditPaper,
        private readonly Collection $formulas,
    ) {}

    public function render(): View|Closure|string
    {
        if (! $this->shouldDisplayFormulasPage($this->creditPaper)) {
            return '';
        }

        return view('components.credit-papers.formulas', [
            'formulaChunks' => $this->formulas->chunk(2),
        ]);
    }
}
