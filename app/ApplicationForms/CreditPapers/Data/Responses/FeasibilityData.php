<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\FeasibilityBusinessData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\FeasibilityPersonData;
use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\CreditPaper;
use App\Models\Application\Person;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FeasibilityData extends Data
{
    public function __construct(
        public bool $enabled,
        public bool $pageBreak,
        public bool $expanded,
        /** @var \App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\FeasibilityBusinessData[] $businesses */
        public array $businesses,
        /** @var \App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\FeasibilityPersonData[] $people */
        public array $people,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        $tree = PartTree::make($creditPaper->application);

        $businesses = $tree->businesses()
            ->sortBy(fn (Business $business) => [
                $business->isPrimaryBusiness() ? 0 : 1,
                $business->display_name,
            ]);

        $people = $tree->people()
            ->sortBy(fn (Person $person) => [
                $person->isPrimaryApplicant() ? 0 : 1,
                $person->display_name,
            ]);

        return new self(
            enabled: $creditPaper->report_data->sections?->feasibility->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->feasibility->expanded ?? true,
            pageBreak: $creditPaper->report_data->sections?->feasibility->pageBreak ?? true,
            businesses: $businesses
                ->map(fn (Business $business) => FeasibilityBusinessData::fromBusiness(
                    business: $business,
                    feasibilityData: $creditPaper->report_data
                        ->businessFeasibilities
                        ->first(fn ($data) => $data->id === $business->id),
                ))
                ->filter->tools
                ->values()
                ->all(),
            people: $people
                ->map(fn (Person $person) => FeasibilityPersonData::fromPerson(
                    person: $person,
                    feasibilityData: $creditPaper->report_data
                        ->personFeasibilities
                        ->first(fn ($data) => $data->id === $person->id),
                ))
                ->filter->tools
                ->values()
                ->all(),
        );
    }
}
