<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use App\Models\Application\Formula;
use App\Nodifi\Support\PartTree\PartTree;
use Str;

class CreditPaperDocument implements CanGeneratePdf, Document
{
    const DEFAULT_COLOUR = '#327E73';

    private Application $application;

    public function __construct(
        private CreditPaper $creditPaper,
    ) {
        // Generating this PDF requires traversing almost every commercial
        // lending relationship on an application. Let's eager load as
        // much as possible.
        $this->creditPaper->load([
            'application.group',
            'application.loan.childParts',
            'application.businesses.calculators.analysis',
            'application.businesses.addresses',
            'application.businesses.parentParts',
            'application.people.calculators',
            'application.people.parentParts',
            'application.people.occupancies.address',
            'application.calculators.analysis',
            'application.calculators.businesses',
            'application.calculators.people',
            'application.commercialEnquiry',
            'application.commercialScenarios.commercialScenarioEntities',
        ]);

        $this->application = $creditPaper->application;
    }

    public function pdfTemplate(): string
    {
        return 'pdf.credit-paper';
    }

    public function name(): string
    {
        return sprintf(
            '%s - %s - %s',
            Str::of($this->application->applicationName())->limit(64, ''),
            Str::of($this->creditPaper->name)->trim('\n\r\t\v\0.')->limit(64, ''),
            $this->creditPaper->id,
        );
    }

    public function data(): array
    {
        $partTree = PartTree::make($this->application);

        return [
            'primaryColour' => $this->application->group->settings->theme->primaryColour ?? static::DEFAULT_COLOUR,
            'creditPaper' => $this->creditPaper,
            'formulas' => Formula::active()->get(),
            'partTree' => $partTree,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return config('features.gotenberg.enabled')
            ? PdfGenerator::Gotenberg
            : PdfGenerator::LaravelPdf;
    }
}
