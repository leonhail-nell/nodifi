<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\ApplicationForms\CreditPapers\Requests\UpdateCreditPaperRequest;
use App\Data\Data;
use App\Models\Application\CommercialEnquiry;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class CreditPaperReportData extends Data
{
    public function __construct(
        public TextData $introduction,
        public TextData $businessBackground,
        public TextData $managementExperience,
        public StructureData $structure,
        public ProposedScenarioData $proposedScenario,
        #[DataCollectionOf(BusinessData::class)]
        public DataCollection $businessDetails,
        #[DataCollectionOf(PersonData::class)]
        public DataCollection $personDetails,
        #[DataCollectionOf(FeasibilityData::class)]
        public DataCollection $businessFeasibilities,
        #[DataCollectionOf(FeasibilityData::class)]
        public DataCollection $personFeasibilities,
        public TextData $businessStrategy = new TextData(),
        public SectionsData $sections = new SectionsData(),
        public CoverPageData $coverPage = new CoverPageData(),
        public ClientOverviewData $clientOverview = new ClientOverviewData(),
        public BrokerContactDetailsData $brokerContactDetails = new BrokerContactDetailsData(),
        public ConsolidatedGroupData $consolidatedGroup = new ConsolidatedGroupData(),
        public BusinessStructureTreeData $businessStructureTree = new BusinessStructureTreeData(),
        public BusinessStructureTreeData $peopleStructureTree = new BusinessStructureTreeData(),
        /** @param \App\Data\CreditPapers\BusinessData[] */
        public array $spvDetails = [],
    ) {}

    public static function fromCommercialEnquiry(?CommercialEnquiry $commercialEnquiry): self
    {
        return new self(
            introduction: new TextData(
                text: $commercialEnquiry?->initial_requirements ?: '',
                enabled: true,
            ),
            businessBackground: new TextData(
                text: $commercialEnquiry?->customer_background ?: '',
                enabled: true,
            ),
            businessStrategy: new TextData(
                text: $commercialEnquiry?->business_strategy ?: '',
                enabled: true,
            ),
            managementExperience: new TextData(
                text: $commercialEnquiry?->management_experience ?: '',
                enabled: true,
            ),
            structure: StructureData::from(),
            proposedScenario: ProposedScenarioData::from(),
            businessDetails: BusinessData::collect([], DataCollection::class),
            personDetails: PersonData::collect([], DataCollection::class),
            businessFeasibilities: FeasibilityData::collect([], DataCollection::class),
            personFeasibilities: FeasibilityData::collect([], DataCollection::class)
        );
    }

    public static function fromUpdateCreditPaperRequest(UpdateCreditPaperRequest $request): self
    {
        return new self(
            sections: new SectionsData(
                coverPage: new SectionData(
                    enabled: $request->input('reportData.coverPage.enabled'),
                    expanded: $request->input('reportData.coverPage.expanded'),
                ),
                tableOfContents: new SectionData(
                    enabled: $request->input('reportData.tableOfContents.enabled'),
                    expanded: $request->input('reportData.tableOfContents.expanded'),
                    pageBreak: $request->input('reportData.tableOfContents.pageBreak'),
                ),
                brokerContactDetails: new SectionData(
                    enabled: $request->input('reportData.brokerContactDetails.enabled'),
                    expanded: $request->input('reportData.brokerContactDetails.expanded'),
                    pageBreak: $request->input('reportData.brokerContactDetails.pageBreak'),
                ),
                purpose: new SectionData(
                    enabled: $request->input('reportData.purpose.enabled'),
                    expanded: $request->input('reportData.purpose.expanded'),
                    pageBreak: $request->input('reportData.purpose.pageBreak'),
                ),
                clientOverview: new SectionData(
                    enabled: $request->input('reportData.clientOverview.enabled'),
                    expanded: $request->input('reportData.clientOverview.expanded'),
                    pageBreak: $request->input('reportData.clientOverview.pageBreak'),
                ),
                consolidatedGroup: new SectionData(
                    enabled: $request->input('reportData.consolidatedGroup.enabled'),
                    expanded: $request->input('reportData.consolidatedGroup.expanded'),
                    pageBreak: $request->input('reportData.consolidatedGroup.pageBreak'),
                ),
                businessStructureTree: new SectionData(
                    enabled: $request->input('reportData.businessStructureTree.enabled'),
                    expanded: $request->input('reportData.businessStructureTree.expanded'),
                    pageBreak: $request->input('reportData.businessStructureTree.pageBreak'),
                ),
                proposedScenario: new SectionData(
                    enabled: $request->input('reportData.proposedScenario.enabled'),
                    expanded: $request->input('reportData.proposedScenario.expanded'),
                    pageBreak: $request->input('reportData.proposedScenario.pageBreak'),
                ),
                businessDetails: new SectionData(
                    enabled: $request->input('reportData.businessDetails.enabled'),
                    expanded: $request->input('reportData.businessDetails.expanded'),
                    pageBreak: $request->input('reportData.businessDetails.pageBreak'),
                ),
                peopleDetails: new SectionData(
                    enabled: $request->input('reportData.peopleDetails.enabled'),
                    expanded: $request->input('reportData.peopleDetails.expanded'),
                    pageBreak: $request->input('reportData.peopleDetails.pageBreak'),
                ),
                feasibility: new SectionData(
                    enabled: $request->input('reportData.feasibility.enabled'),
                    expanded: $request->input('reportData.feasibility.expanded'),
                    pageBreak: $request->input('reportData.feasibility.pageBreak'),
                ),
                formulas: new SectionData(
                    enabled: $request->input('reportData.formulas.enabled'),
                    expanded: $request->input('reportData.formulas.expanded'),
                    // The formulas page is the last page in the PDF so we don't want a page break after
                    pageBreak: false,
                ),
            ),
            coverPage: new CoverPageData(
                colour: $request->input('reportData.coverPage.documentColour'),
                title: $request->input('reportData.coverPage.title'),
                subtitle: $request->input('reportData.coverPage.subtitle'),
            ),
            brokerContactDetails: new BrokerContactDetailsData(
                group: $request->input('reportData.brokerContactDetails.group'),
                users: $request->collect('reportData.brokerContactDetails.people')->all(),
            ),
            introduction: new TextData(
                text: $request->input('reportData.purpose.content') ?: '',
                enabled: $request->input('reportData.purpose.enabled'),
            ),
            clientOverview: new ClientOverviewData(
                showPrimaryBorrowerDetails: $request->input('reportData.clientOverview.showPrimaryBorrowerDetails'),
            ),
            businessBackground: new TextData(
                text: $request->input('reportData.clientOverview.businessBackground') ?: '',
                enabled: $request->input('reportData.clientOverview.showBusinessBackground'),
            ),
            businessStrategy: new TextData(
                text: $request->input('reportData.clientOverview.businessStrategy') ?: '',
                enabled: $request->input('reportData.clientOverview.showBusinessStrategy'),
            ),
            managementExperience: new TextData(
                text: $request->input('reportData.clientOverview.managementExperience') ?: '',
                enabled: $request->input('reportData.clientOverview.showManagementExperience'),
            ),
            consolidatedGroup: new ConsolidatedGroupData(
                financialScorecard: $request->input('reportData.consolidatedGroup.financialScorecard'),
                profitability: $request->input('reportData.consolidatedGroup.profitability'),
                cashFlow: $request->input('reportData.consolidatedGroup.cashFlow'),
                fundingAndDebtServicing: $request->input('reportData.consolidatedGroup.fundingAndDebtServicing'),
                businessValue: $request->input('reportData.consolidatedGroup.businessValue'),
                industryAnalysis: $request->input('reportData.consolidatedGroup.industryAnalysis'),
                observations: $request->input('reportData.consolidatedGroup.observations'),
            ),
            structure: new StructureData(),
            businessStructureTree: new BusinessStructureTreeData(
                structures: BusinessStructureTreeNodeData::collect(
                    $request->collect('reportData.businessStructureTree.structures')
                        ->map(fn ($arr) => new BusinessStructureTreeNodeData(
                            id: data_get($arr, 'id'),
                            enabled: data_get($arr, 'enabled'),
                        ))
                        ->all(),
                    DataCollection::class
                )
            ),
            peopleStructureTree: new BusinessStructureTreeData(
                structures: BusinessStructureTreeNodeData::collect(
                    $request->collect('reportData.businessStructureTree.personStructures')
                        ->map(fn ($arr) => new BusinessStructureTreeNodeData(
                            id: data_get($arr, 'id'),
                            enabled: data_get($arr, 'enabled'),
                        ))
                        ->all(),
                    DataCollection::class
                )
            ),
            proposedScenario: new ProposedScenarioData(
                includeScenario: $request->input('reportData.proposedScenario.enabled'),
                id: $request->input('reportData.proposedScenario.scenario'),
                servicing: $request->input('reportData.proposedScenario.debtServicingRatios'),
                commentary: $request->input('reportData.proposedScenario.commentary'),
                entitySummary: $request->input('reportData.proposedScenario.entitySummary'),
                sourceAndFunds: $request->input('reportData.proposedScenario.sourceAndFunds'),
                facilitiesDetailsBreakdown: $request->input('reportData.proposedScenario.facilitiesDetailsBreakdown'),
            ),
            businessDetails: BusinessData::collect(
                $request->collect('reportData.businessDetails.businesses')->map(fn ($arr) => new BusinessData(
                    id: data_get($arr, 'id'),
                    details: data_get($arr, 'details'),
                    financialScorecard: data_get($arr, 'financialScorecard'),
                    financialAnalysis: data_get($arr, 'financialAnalysis'),
                )),
                DataCollection::class
            ),
            spvDetails: $request->collect('reportData.businessDetails.people')
                ->map(BusinessData::fromArray(...))
                ->all(),
            personDetails: PersonData::collect(
                $request->collect('reportData.peopleDetails.people')->map(fn ($arr) => new PersonData(
                    id: data_get($arr, 'id'),
                    personalDetails: data_get($arr, 'personalDetails'),
                    idInformation: data_get($arr, 'idInformation'),
                    creditInformation: data_get($arr, 'creditInformation'),
                    addressHistory: data_get($arr, 'addressHistory'),
                    assetsAndLiabilities: data_get($arr, 'assetsAndLiabilities'),
                    incomes: data_get($arr, 'incomes'),
                    generalExpenses: data_get($arr, 'generalExpenses'),
                )),
                DataCollection::class
            ),
            businessFeasibilities: FeasibilityData::collect(
                $request->collect('reportData.feasibility.businesses')->map(fn ($arr) => new FeasibilityData(
                    id: data_get($arr, 'id'),
                    calculators: CalculatorData::collect(collect(data_get($arr, 'tools'))->map(fn ($arr) => new CalculatorData(
                        id: data_get($arr, 'id'),
                        enabled: data_get($arr, 'enabled'),
                    )), DataCollection::class),
                    pageBreak: data_get($arr, 'pageBreak') ?: false,
                )),
                DataCollection::class
            ),
            personFeasibilities: FeasibilityData::collect(
                $request->collect('reportData.feasibility.people')->map(fn ($arr) => new FeasibilityData(
                    id: data_get($arr, 'id'),
                    calculators: CalculatorData::collect(collect(data_get($arr, 'tools'))->map(fn ($arr) => new CalculatorData(
                        id: data_get($arr, 'id'),
                        enabled: data_get($arr, 'enabled'),
                    )), DataCollection::class),
                    pageBreak: data_get($arr, 'pageBreak') ?: false,
                )),
                DataCollection::class
            )
        );
    }
}
