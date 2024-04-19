<?php

declare(strict_types=1);

namespace App\Documents;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper as CreditPaperModel;
use App\Nodifi\Support\PartTree\PartTree;
use App\View\Components\ApexTree\Node as ApexTreeData;

class CreditPaperDocument implements Document, CanGeneratePdf
{
    public function __construct(
        private Application $application,
        private CreditPaperModel $creditPaper,
    ) {
    }

    public function pdfTemplate(): string
    {
        return 'pdf.credit-paper';
    }

    public function name(): string
    {
        return sprintf(
            'Credit Paper (%s) - %s - %s',
            $this->creditPaper->id,
            $this->application->applicationName(),
            trim($this->creditPaper->name, "\n\r\t\v\0."),
        );
    }

    public function data(): array
    {
        $partTree = PartTree::make($this->application);

        $primaryBorrowerRoleTree = ApexTreeData::fromNodeData(
            NodeData::fromPart($partTree->primaryStructure())
        );

        $otherStructuresRoleTree = $partTree
            ->specialPurposeVehicles()
            ->map(NodeData::fromPart(...))
            ->map(ApexTreeData::fromNodeData(...));

        return [
            'primaryBorrowerRoleTree' => $primaryBorrowerRoleTree,
            'otherStructuresRoleTree' => $otherStructuresRoleTree,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::LaravelPdf;
    }
}
