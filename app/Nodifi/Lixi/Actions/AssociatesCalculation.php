<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Calculation;
use App\Nodifi\Enum\Values\ApplicationType;

class AssociatesCalculation extends LixiAction
{
    public function execute(): void
    {
        if ($this->getApplication()->leads()->exists()) {
            return;
        }

        $this->getApplication()->calculation()->save(
            Calculation::make()->forceFill([
                'application_type' => ApplicationType::consumerIndividual()->value,
                'primary_applicant_id' => $this->primaryApplicant(),
                'primary_applicant_type' => 'people',
            ])
        );
    }

    private function primaryApplicant(): ?string
    {
        $applicants = collect($this->getPackage()->application()->personApplicant);

        // We always create an empty people resource if there is no personApplicant resources.
        // If there are no personApplicant resources, there will be no fam resource mapping.
        if ($applicants->isEmpty()) {
            return $this->getApplication()->people()->value('id');
        }

        return $this->getFamResource(
            $applicants->sortByDesc->isPrimaryApplicant()->first()->uniqueID
        );
    }
}
