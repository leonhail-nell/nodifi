<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

class AssociateTrustApplicants extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->trustApplicant)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->each(function (TrustApplicant $applicant) {
                $this->setFamResource(
                    $applicant->identifier(),
                    $this->getApplication()->businesses()->save(
                        Resources::getModel('businesses')->forceFill($applicant->toNodifi())
                    )->getKey()
                );
            });
    }
}
