<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

class AssociatePersonApplicants extends LixiAction
{
    public function execute(): void
    {
        collect(data_get($this->getPackage()->application(), 'personApplicant'))
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->sortBy(fn (PersonApplicant $applicant) => $applicant->primaryApplicant->isYes())
            ->each(function (PersonApplicant $applicant, $key) {
                $this->setFamResource(
                    $applicant->identifier(),
                    /** @var \App\Models\Application\Person $person */
                    ($person = $this->getApplication()->people()->create(
                        Resources::getModel('people')->forceFill($this->prepareApplicant($applicant))->toArray()
                    ))->getKey()
                );

                if (($kind = $this->applicantKind($applicant)->value) ?? null) {
                    tap($person->parentParts()->create([
                        'priority' => $applicant->primaryApplicant->isYes() ? 1 : $key + 1,
                    ]), function (Part $part) use ($kind) {
                        $part->application()->associate($this->getApplication());
                        $part->kind()->associate(Resources::getModel('kinds')->forceFill(['id' => $kind]));
                        $part->save();
                    });
                }
            });
    }

    protected function applicantKind(PersonApplicant $applicant): ?PartKind
    {
        if ($applicant->primaryApplicant->isYes() && $applicant->applicantType->isBorrower()) {
            return PartKind::applicant();
        }

        if ($applicant->primaryApplicant->isNo() && $applicant->applicantType->isBorrower()) {
            return PartKind::nonBorrowingSpouse();
        }

        if ($applicant->applicantType->isGuarantor()) {
            return PartKind::guarantor();
        }

        return null;
    }

    private function prepareApplicant(PersonApplicant $applicant): array
    {
        return tap($applicant->toNodifi(), function (array &$data) use ($applicant): void {
            if ($household = $this->getPackage()->resource($applicant->x_Household)) {
                $data = array_merge($data, $household->toNodifi());
            }
        });
    }
}
