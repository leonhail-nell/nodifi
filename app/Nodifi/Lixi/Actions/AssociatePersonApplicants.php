<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\Lixi\Resources\Contracts\UniquelyIdentifiable;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\ProofOfIdentity;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;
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

                    // Create financial scorecard for applicants & SPVs
                    if ($kind->isSpecialPurposeVehicle() || $kind->isApplicant()) {
                        app(CreateEntityScorecard::class)->__invoke($person->refresh());
                    }
                }
            });
    }

    private function prepareApplicant(PersonApplicant $applicant): array
    {
        return tap($applicant->toNodifi(), function (array &$data) use ($applicant): void {
            if ($household = $this->getPackage()->resource($applicant->x_Household)) {
                $data = array_merge($data, $household->toNodifi());
            }

            // Map sole trader applicant data if it exists
            collect($this->getPackage()->application()->relatedCompany)
                ->filter(fn (RelatedCompany $soleTraderCompany) => $this->isSoleTraderToSync($soleTraderCompany, $applicant->identifier()))
                ->map(fn (RelatedCompany $soleTraderCompany) => array_filter([
                    ...$soleTraderCompany->toNodifiAsPerson(),
                    'primary_business_location_id' => filled($addressRef = $soleTraderCompany->getAddressReference()) && $this->hasFamResource($addressRef)
                        ? $this->getFamResource($addressRef)
                        : null,
                ]))
                ->each(function ($soleTraderData) use (&$data) {
                    $data = array_merge($data, $soleTraderData);
                });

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

    private function createPerson(?array $attributes = []): Person
    {
        return $this->getApplication()->people()->forceCreate($attributes ?: []);
    }

    private function applicantKind(int $key): ?PartKind
    {
        // Unless the primary applicant is a person, we shouldn't set applicant part kinds
        if (! $this->getPackage()->applicant() instanceof PersonApplicant) {
            return null;
        }

        return match (true) {
            $key === 0 => PartKind::applicant(),
            // Only applicants are supported on commercial individual applications
            // For consumer ones we default to NBS but user can update in nodifi if required
            $key === 1 => $this->getApplication()->loan?->isCommercial()
                ? PartKind::applicant()
                : PartKind::nonBorrowingSpouse(),
            default => null
        };
    }

    /**
     *  Sole traders don't need to create separate business role tree entries.
     *  We should just ensure the sole trader data is updated accordingly on the person record
     *  prior to doing the HydrateRoleTree step.
     */
    private function isSoleTraderToSync(RelatedCompany $related, string $identifier): bool
    {
        return $related->isSoleTrader()
            && collect($related->beneficialOwner)
                ->first()
                ?->reference() === $identifier;
    }
}
