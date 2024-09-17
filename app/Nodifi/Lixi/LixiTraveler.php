<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Application\ReferralHub;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class LixiTraveler
{
    use Makeable;

    protected Application $application;

    protected LixiPackage $package;

    protected Collection $famResources;

    protected ?ReferralHub $referralHub;

    protected Form $referralType;

    public function __construct()
    {
        $this->famResources = collect();
        $this->referralHub = null;
    }

    public function setApplication(Application $application): self
    {
        $this->application = $application;

        return $this;
    }

    public function setFamResource(string $lixiId, string $famId): self
    {
        $this->famResources = $this->famResources->merge([$lixiId => $famId]);

        return $this;
    }

    public function setLixiPackage(LixiPackage $package): self
    {
        $this->package = $package;

        return $this;
    }

    public function getApplication(): Application
    {
        return $this->application;
    }

    public function getFamResource(?string $key): ?string
    {
        return Arr::get($this->famResources->toArray(), $key);
    }

    public function getPackage(): LixiPackage
    {
        return $this->package;
    }

    public function hasFamResource(?string $key): bool
    {
        return $this->famResources->has($key);
    }

    public function getReferralHub(): ?ReferralHub
    {
        return $this->referralHub;
    }

    public function setReferralHub(?ReferralHub $referralHub): self
    {
        $this->referralHub = $referralHub;

        return $this;
    }

    public function getReferralType(): Form
    {
        return $this->referralType;
    }

    public function setReferralType(Form $referralType): self
    {
        $this->referralType = $referralType;

        return $this;
    }

    /**
     * @throws \InvalidArgumentException If unable to find a related company or person
     */
    public function getRelatedEntity(?string $uniqueIdentifier): RelatedCompany|RelatedPerson
    {
        throw_if(
            is_null($uniqueIdentifier),
            new InvalidArgumentException('Unable to identify related entity. No identifier provided.'),
        );

        if ($person = collect($this->package->application()->relatedPerson)->firstWhere('uniqueID', $uniqueIdentifier)) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson $person */
            return $person;
        }

        if ($company = collect($this->package->application()->relatedCompany)->firstWhere('uniqueID', $uniqueIdentifier)) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany $company */
            return $company;
        }

        throw new InvalidArgumentException(
            "Unable to find `RelatedCompany` or `RelatedPerson` for `{$uniqueIdentifier}`",
        );
    }

    public function getRelatedResource(RelatedCompany|RelatedPerson $related): Business|Person|null
    {
        return (match (true) {
            $related instanceof RelatedPerson => Person::query(),
            $related instanceof RelatedCompany => Business::query(),
        })->with('application.loan')->find($this->getFamResource($related->uniqueID));
    }

    public function ensureRelatedEntityExists(RelatedCompany|RelatedPerson $related): Business|Person
    {
        return match (true) {
            $related instanceof RelatedCompany => $this->ensureRelatedCompanyExists($related),
            $related instanceof RelatedPerson => $this->ensureRelatedPersonExists($related),
        };
    }

    /**
     * @throws \InvalidArgumentException If the RelatedCompany does not have a uniqueID set
     */
    private function ensureRelatedCompanyExists(RelatedCompany $related): Business
    {
        throw_if(is_null($related->uniqueID), new InvalidArgumentException('Unable to identify related company.'));

        if ($business = Business::find($this->getFamResource($related->uniqueID))) {
            return $business;
        }

        return tap(
            $this->getApplication()->businesses()->create($related->toNodifi()),
            fn (Business $business) => $this->setFamResource($related->uniqueID, $business->getKey())
        );
    }

    private function ensureRelatedPersonExists(RelatedPerson $related): Person
    {
        throw_if(is_null($related->uniqueID), new InvalidArgumentException('Unable to identify related person.'));

        if ($person = Person::find($this->getFamResource($related->uniqueID))) {
            return $person;
        }

        return tap(
            $this->getApplication()->people()->create($related->toNodifi()),
            fn (Person $person) => $this->setFamResource($related->uniqueID, $person->getKey())
        );
    }
}
