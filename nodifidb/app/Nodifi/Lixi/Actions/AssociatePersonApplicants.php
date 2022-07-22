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

    private function prepareApplicant(PersonApplicant $applicant): array
    {
        return tap($applicant->toNodifi(), function (array &$data) use ($applicant): void {
            if ($household = $this->getPackage()->resource($applicant->x_Household)) {
                $data = array_merge($data, $household->toNodifi());
            }

            collect($applicant->proofOfIdentity)
                ->filter(fn (ProofOfIdentity $proof) => $this->isAcceptedProofOfIdentity($proof))
                ->map->toNodifi()
                ->each(function ($proof) use (&$data) {
                    $data = array_merge($data, $proof);
                });
        });
    }

    private function isAcceptedProofOfIdentity(ProofOfIdentity $proof): bool
    {
        return $proof->isAustralianDriversLicence()
            || $proof->isPassport()
            || $proof->isMedicare();
    }

    private function createPeopleFromApplicants(): void
    {
        collect(data_get($this->getPackage()->application(), 'personApplicant'))
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->sortByDesc(fn (PersonApplicant $applicant) => $applicant->isPrimaryApplicant())
            ->values()
            ->each(function (PersonApplicant $applicant, $key) {
                $this->setFamResource(
                    $applicant->identifier(),
                    ($person = $this->createPerson(
                        Resources::getModel('people')->forceFill($this->prepareApplicant($applicant))->toArray()
                    ))->getKey()
                );

                $this->associatePersonParts($person, [
                    'priority' => $key + 1,
                ], $this->applicantKind($key));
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

    private function associatePersonParts(Person $person, array $partAttributes, ?PartKind $kind): void
    {
        tap($person->parentParts()->make($partAttributes), function (Part $part) use ($kind) {
            $part->application()->associate($this->getApplication());
            $part->kind()->associate($kind->value ?? null);
            $part->parent()->associate($this->getApplication()->loan);
            $part->save();
        });
    }

    private function applicantKind(int $key): ?PartKind
    {
        switch (true) {
            case $key === 0: return PartKind::applicant();
            case $key === 1: return PartKind::nonBorrowingSpouse();
            default: return null;
        }
    }
}
