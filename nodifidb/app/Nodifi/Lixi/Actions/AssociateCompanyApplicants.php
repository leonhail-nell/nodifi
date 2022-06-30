<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Part;
use App\Nodifi\Lixi\Concerns\IdentifiesApplicantPart;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

class AssociateCompanyApplicants extends LixiAction
{
    use IdentifiesApplicantPart;

    public function execute(): void
    {
        collect($this->getPackage()->application()->companyApplicant)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (CompanyApplicant $applicant, $key) {
                $this->setFamResource(
                    $applicant->identifier(),
                    /** @var \App\Models\Application\Business $business */
                    ($business = $this->getApplication()->businesses()->save(
                        Resources::getModel('businesses')->forceFill($applicant->toNodifi())
                    ))->getKey()
                );

                if (($kind = $this->applicantKind($applicant)) ?? null) {
                    tap($business->parentParts()->make([
                        'priority' => $applicant->isPrimaryApplicant() ? 1 : $key + 1,
                    ]), function (Part $part) use ($kind) {
                        $part->application()->associate($this->getApplication());
                        $part->kind()->associate($kind->value);
                        $part->parent()->associate($this->getApplication()->loan);
                        $part->save();
                    });
                }
            });
    }
}
