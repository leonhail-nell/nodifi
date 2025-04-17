<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity;
use App\Nodifi\Lixi\Resources\Package\Content\CreditReport;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;

class AssociatePersonApplicants extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->personApplicant)
            ->reject(fn (UniquelyIdentifiable $r) => blank($r->identifier()))
            ->reject(fn (UniquelyIdentifiable $r) => $this->hasFamResource($r->identifier()))
            ->sortByDesc(fn (PersonApplicant $applicant) => $applicant->isPrimaryApplicant())
            ->values()
            ->each(function (PersonApplicant $applicant, $key) {
                $this->setFamResource(
                    $applicant->identifier(),
                    ($person = $this->createPerson(
                        Person::make()->forceFill($this->prepareApplicant($applicant))->toArray()
                    ))->getKey()
                );

                if ($kind = $this->applicantKind($key)) {
                    AddApplicationPart::make($this->getApplication())
                        ->add($person)
                        ->toLoan()
                        ->as($kind)
                        ->withPriority($key + 1)
                        ->save();
                }
            });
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

            collect($this->getPackage()->package->content->creditReport)
                ->filter(fn (CreditReport $r) => $r->x_Party === $applicant->identifier())
                ->map->toNodifi()
                ->each(function ($report) use (&$data) {
                    $data = array_merge($data, $report);
                });
        });
    }

    private function isAcceptedProofOfIdentity(ProofOfIdentity $proof): bool
    {
        return $proof->isAustralianDriversLicence()
            || $proof->isPassport()
            || $proof->isMedicare();
    }

    private function createPerson(?array $attributes = []): Person
    {
        return $this->getApplication()->people()->create($attributes);
    }

    private function applicantKind(int $key): ?PartKind
    {
        // Unless the primary applicant is a person, we shouldn't set applicant part kinds
        if (! $this->getPackage()->applicant() instanceof PersonApplicant) {
            return null;
        }

        return match (true) {
            $key === 0 => PartKind::applicant(),
            $key === 1 => PartKind::nonBorrowingSpouse(),
            default => null
        };
    }
}
