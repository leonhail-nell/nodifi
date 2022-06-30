<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Enum\Kinds\Person as PersonKind;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity;

class AssociatePersonApplicants extends LixiAction
{
    public function execute(): void
    {
        if ($this->shouldCreateDefaultPerson()) {
            $this->createDefaultPerson();

            return;
        }

        $this->createPeopleFromApplicants();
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

            collect($applicant->proofOfIdentity)
                ->filter(fn (ProofOfIdentity $proof) => $proof->isAustralianDriversLicence() || $proof->isPassport())
                ->map->toNodifi()
                ->each(function ($proof) use (&$data) {
                    $data = array_merge($data, $proof);
                });
        });
    }

    private function createPeopleFromApplicants(): void
    {
        collect(data_get($this->getPackage()->application(), 'personApplicant'))
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->sortByDesc(fn (PersonApplicant $applicant) => $applicant->primaryApplicant->isYes())
            ->each(function (PersonApplicant $applicant, $key) {
                $this->setFamResource(
                    $applicant->identifier(),
                    ($person = $this->createPerson(
                        Resources::getModel('people')->forceFill($this->prepareApplicant($applicant))->toArray()
                    ))->getKey()
                );

                if (($kind = $this->applicantKind($applicant)) ?? null) {
                    $this->associatePersonParts($person, [
                        'priority' => $applicant->primaryApplicant->isYes() ? 1 : $key + 1,
                    ], $kind);
                }
            });
    }

    private function shouldCreateDefaultPerson(): bool
    {
        return ! $this->getPackage()->has('content.application.personApplicant')
            && ! $this->getPackage()->has('content.application.companyApplicant');
    }

    private function createDefaultPerson(): void
    {
        $this->associatePersonParts($this->createPerson([
            'kind_id' => PersonKind::individual()->value,
        ]), [
            'priority' => 1,
        ], PartKind::applicant());
    }

    private function createPerson(?array $attributes = []): Person
    {
        return $this->getApplication()->people()->create($attributes);
    }

    private function associatePersonParts(Person $person, array $partAttributes, PartKind $kind): void
    {
        tap($person->parentParts()->make($partAttributes), function (Part $part) use ($partAttributes, $kind) {
            $part->application()->associate($this->getApplication());
            $part->kind()->associate($kind->value);
            $part->parent()->associate($this->getApplication()->loan);
            $part->save();
        });
    }
}
