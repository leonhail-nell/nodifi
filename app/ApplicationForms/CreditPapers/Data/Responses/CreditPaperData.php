<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\Data\Data;
use App\Models\Application\CreditPaper;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CreditPaperData extends Data
{
    use GeneratesPdfUrl;

    public function __construct(
        public string $id,
        public string $name,
        public bool $shouldDisplayReportUri,
        public bool $isPrimaryBorrowerBusiness,
        public string $reportUri,
        public CoverPageData $coverPage,
        public TableOfContentsData $tableOfContents,
        public BrokerContactDetailsData $brokerContactDetails,
        public PurposeData $purpose,
        public ClientOverviewData $clientOverview,
        public ConsolidatedGroupData $consolidatedGroup,
        public BusinessStructureTreeData $businessStructureTree,
        public ProposedScenarioData $proposedScenario,
        public BusinessDetailsData $businessDetails,
        public FeasibilityData $feasibility,
        public PeopleDetailsData $peopleDetails,
        public FormulasData $formulas,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            id: $creditPaper->id,
            name: $creditPaper->name,
            shouldDisplayReportUri: filled($creditPaper->generated_at),
            isPrimaryBorrowerBusiness: filled($creditPaper->application->primaryBusiness()),
            reportUri: filled($creditPaper->report_uri) ? self::fileUrl($creditPaper->report_uri) : '',
            coverPage: CoverPageData::fromCreditPaper($creditPaper),
            tableOfContents: TableOfContentsData::fromCreditPaper($creditPaper),
            brokerContactDetails: BrokerContactDetailsData::fromCreditPaper($creditPaper),
            purpose: PurposeData::fromCreditPaper($creditPaper),
            clientOverview: ClientOverviewData::fromCreditPaper($creditPaper),
            consolidatedGroup: ConsolidatedGroupData::from($creditPaper),
            businessStructureTree: BusinessStructureTreeData::fromCreditPaper($creditPaper),
            proposedScenario: ProposedScenarioData::fromCreditPaper($creditPaper),
            businessDetails: BusinessDetailsData::fromCreditPaper($creditPaper),
            feasibility: FeasibilityData::fromCreditPaper($creditPaper),
            peopleDetails: PeopleDetailsData::fromCreditPaper($creditPaper),
            formulas: FormulasData::fromCreditPaper($creditPaper),
            createdAt: $creditPaper->created_at,
            updatedAt: $creditPaper->updated_at
        );
    }
}
