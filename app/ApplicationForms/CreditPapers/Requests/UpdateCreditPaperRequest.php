<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Requests;

use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\Group;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCreditPaperRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'nullable',
                'string',
            ],
            'reportData' => [
                'required',
                'array',
            ],

            // Cover page.
            'reportData.coverPage.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.coverPage.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.coverPage.documentColour' => [
                'present',
                'hex_color',
            ],
            'reportData.coverPage.title' => [
                'present',
                'string',
            ],
            'reportData.coverPage.subtitle' => [
                'present',
                'string',
            ],

            // Table of contents.
            'reportData.tableOfContents.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.tableOfContents.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.tableOfContents.pageBreak' => [
                'present',
                'boolean',
            ],

            // Broker contact details.
            'reportData.brokerContactDetails.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.brokerContactDetails.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.brokerContactDetails.pageBreak' => [
                'present',
                'boolean',
            ],
            'reportData.brokerContactDetails.group' => [
                'present',
                'string',
                Rule::exists(Group::class, 'id'),
            ],
            'reportData.brokerContactDetails.people' => [
                'present',
                'array',
            ],
            'reportData.brokerContactDetails.people.*' => [
                'required',
                'string',
                Rule::exists(User::class, 'id'),
            ],

            // Purpose.
            'reportData.purpose.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.purpose.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.purpose.pageBreak' => [
                'present',
                'boolean',
            ],
            'reportData.purpose.content' => [
                'present',
                'string',
                'nullable',
            ],

            // Client overview.
            'reportData.clientOverview.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.clientOverview.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.clientOverview.pageBreak' => [
                'present',
                'boolean',
            ],
            'reportData.clientOverview.showBusinessBackground' => [
                'present',
                'boolean',
            ],
            'reportData.clientOverview.showBusinessStrategy' => [
                'present',
                'boolean',
            ],
            'reportData.clientOverview.showManagementExperience' => [
                'present',
                'boolean',
            ],
            'reportData.clientOverview.showPrimaryBorrowerDetails' => [
                'present',
                'boolean',
            ],
            'reportData.clientOverview.businessBackground' => [
                'present',
                'string',
                'nullable',
            ],
            'reportData.clientOverview.businessStrategy' => [
                'present',
                'string',
                'nullable',
            ],
            'reportData.clientOverview.managementExperience' => [
                'present',
                'string',
                'nullable',
            ],

            // Consolidated group.
            'reportData.consolidatedGroup.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.consolidatedGroup.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.consolidatedGroup.pageBreak' => [
                'present',
                'boolean',
            ],
            'reportData.consolidatedGroup.financialScorecard' => [
                'present',
                'boolean',
            ],
            'reportData.consolidatedGroup.profitability' => [
                'present',
                'boolean',
            ],
            'reportData.consolidatedGroup.cashFlow' => [
                'present',
                'boolean',
            ],
            'reportData.consolidatedGroup.fundingAndDebtServicing' => [
                'present',
                'boolean',
            ],
            'reportData.consolidatedGroup.businessValue' => [
                'present',
                'boolean',
            ],
            'reportData.consolidatedGroup.industryAnalysis' => [
                'present',
                'boolean',
            ],
            'reportData.consolidatedGroup.observations' => [
                'present',
                'boolean',
            ],

            // Business tree structure.
            'reportData.businessStructureTree.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.businessStructureTree.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.businessStructureTree.pageBreak' => [
                'present',
                'boolean',
            ],
            'reportData.businessStructureTree.structures' => [
                'present',
                'array',
            ],
            'reportData.businessStructureTree.structures.*.id' => [
                'required',
                'string',
                Rule::exists(Part::class, 'id')->where('application_id', $this->application?->id),
            ],
            'reportData.businessStructureTree.structures.*.enabled' => [
                'required',
                'boolean',
            ],
            'reportData.businessStructureTree.personStructures' => [
                'present',
                'array',
            ],
            'reportData.businessStructureTree.personStructures.*.id' => [
                'required',
                'string',
                Rule::exists(Part::class, 'id')->where('application_id', $this->application?->id),
            ],
            'reportData.businessStructureTree.personStructures.*.enabled' => [
                'required',
                'boolean',
            ],

            // Proposed scenario.
            'reportData.proposedScenario.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.proposedScenario.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.proposedScenario.pageBreak' => [
                'present',
                'boolean',
            ],
            'reportData.proposedScenario.entitySummary' => [
                'present',
                'boolean',
            ],
            'reportData.proposedScenario.sourceAndFunds' => [
                'present',
                'boolean',
            ],
            'reportData.proposedScenario.debtServicingRatios' => [
                'present',
                'boolean',
            ],
            'reportData.proposedScenario.commentary' => [
                'present',
                'boolean',
            ],
            'reportData.proposedScenario.facilitiesDetailsBreakdown' => [
                'present',
                'boolean',
            ],
            'reportData.proposedScenario.scenario' => [
                'present',
                'string',
                'nullable',
                Rule::exists(CommercialScenario::class, 'id')->where('application_id', $this->application?->id),
            ],

            // Business details.
            'reportData.businessDetails.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.businessDetails.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.businessDetails.pageBreak' => [
                'present',
                'boolean',
            ],
            'reportData.businessDetails.businesses' => [
                'present',
                'array',
            ],
            'reportData.businessDetails.businesses.*.id' => [
                'required',
                'string',
                Rule::exists(Business::class, 'id')->where('application_id', $this->application?->id),
            ],
            'reportData.businessDetails.businesses.*.details' => [
                'required',
                'boolean',
            ],
            'reportData.businessDetails.businesses.*.financialScorecard' => [
                'required',
                'boolean',
            ],
            'reportData.businessDetails.businesses.*.financialAnalysis' => [
                'required',
                'boolean',
            ],
            'reportData.businessDetails.people' => [
                'present',
                'array',
            ],
            'reportData.businessDetails.people.*.id' => [
                'required',
                'string',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application?->id),
            ],
            'reportData.businessDetails.people.*.details' => [
                'required',
                'boolean',
            ],
            'reportData.businessDetails.people.*.financialScorecard' => [
                'required',
                'boolean',
            ],
            'reportData.businessDetails.people.*.financialAnalysis' => [
                'required',
                'boolean',
            ],

            // Feasibility.
            'reportData.feasibility.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.feasibility.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.feasibility.pageBreak' => [
                'present',
                'boolean',
            ],
            'reportData.feasibility.businesses' => [
                'present',
                'array',
            ],
            'reportData.feasibility.businesses.*.id' => [
                'required',
                'string',
                Rule::exists(Business::class, 'id')->where('application_id', $this->application?->id),
            ],
            'reportData.feasibility.businesses.*.tools' => [
                'present',
                'array',
            ],
            'reportData.feasibility.businesses.*.tools.*.id' => [
                'required',
                Rule::exists('calculators')->where('application_id', $this->application?->id),
            ],
            'reportData.feasibility.businesses.*.tools.*.enabled' => [
                'required',
                'boolean',
            ],
            'reportData.feasibility.people' => [
                'present',
                'array',
            ],
            'reportData.feasibility.people.*.id' => [
                'required',
                'string',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application?->id),
            ],
            'reportData.feasibility.people.*.tools' => [
                'present',
                'array',
            ],
            'reportData.feasibility.people.*.tools.*.id' => [
                'required',
                Rule::exists('calculators')->where('application_id', $this->application?->id),
            ],
            'reportData.feasibility.people.*.tools.*.enabled' => [
                'required',
                'boolean',
            ],

            // People details.
            'reportData.peopleDetails.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.peopleDetails.expanded' => [
                'present',
                'boolean',
            ],
            'reportData.peopleDetails.pageBreak' => [
                'present',
                'boolean',
            ],
            'reportData.peopleDetails.people' => [
                'present',
                'array',
            ],
            'reportData.peopleDetails.people.*.id' => [
                'required',
                'string',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application?->id),
            ],
            'reportData.peopleDetails.people.*.personalDetails' => [
                'required',
                'boolean',
            ],
            'reportData.peopleDetails.people.*.idInformation' => [
                'required',
                'boolean',
            ],
            'reportData.peopleDetails.people.*.creditInformation' => [
                'required',
                'boolean',
            ],
            'reportData.peopleDetails.people.*.addressHistory' => [
                'required',
                'boolean',
            ],
            'reportData.peopleDetails.people.*.assetsAndLiabilities' => [
                'required',
                'boolean',
            ],
            'reportData.peopleDetails.people.*.incomes' => [
                'required',
                'boolean',
            ],
            'reportData.peopleDetails.people.*.generalExpenses' => [
                'required',
                'boolean',
            ],
            'reportData.formulas.enabled' => [
                'present',
                'boolean',
            ],
            'reportData.formulas.expanded' => [
                'present',
                'boolean',
            ],
        ];
    }
}
