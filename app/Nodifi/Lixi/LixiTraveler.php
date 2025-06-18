<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Application\ReferralHub;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson;
use App\User;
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

    protected ?int $group = null;

    protected ?int $owner = null;

    public function __construct()
    {
        $this->famResources = collect();
        $this->referralHub = null;
        $this->referralType = Form::myCrmTickFlick();
    }

    public function setApplication(Application $application): self
    {
        $this->application = $application;

        return $this;
    }

    public function setOwner(?int $id): self
    {
        $this->owner = $id;

        return $this;
    }

    public function setGroup(?int $id): self
    {
        $this->group = $id;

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

    public function getGroup(): Group
    {
        return once(fn () => Group::where('id', $this->group)->firstOrFail());
    }

    public function getOwner(): User
    {
        return once(fn () => match (true) {
            filled($this->owner) => User::active()->where('id', $this->owner)->firstOrFail(),
            default => User::active()->where('email', $this->getPackage()->getBroker()->email)->firstOrFail()
        });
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
     * @throws \InvalidArgumentException If unable to find a related entity
     */
    public function getRelatedEntity(string $uniqueIdentifier): RelatedCompany|RelatedPerson|PersonApplicant|CompanyApplicant|null
    {
        if ($entity = collect($this->package->application()->relatedPerson)->firstWhere('uniqueID', $uniqueIdentifier)) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedPerson $entity */
            return $entity;
        }

        if ($entity = collect($this->package->application()->relatedCompany)->firstWhere('uniqueID', $uniqueIdentifier)) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RelatedCompany $entity */
            return $entity;
        }

        if ($entity = collect($this->package->application()->personApplicant)->firstWhere('uniqueID', $uniqueIdentifier)) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant $entity */
            return $entity;
        }

        if ($entity = collect($this->package->application()->companyApplicant)->firstWhere('uniqueID', $uniqueIdentifier)) {
            /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant $entity */
            return $entity;
        }

        return null;
    }

    public function getRelatedResource(RelatedCompany|RelatedPerson $related): Business|Person
    {
        return (match (true) {
            $related instanceof RelatedPerson => Person::query(),
            $related instanceof RelatedCompany => Business::query(),
        })->with('application.loan')->findOrFail($this->getFamResource($related->uniqueID));
    }

    public function ensureRelatedEntityExists(RelatedCompany|RelatedPerson|PersonApplicant|CompanyApplicant $related): Business|Person
    {
        return match (true) {
            $related instanceof RelatedCompany,
            $related instanceof CompanyApplicant => $this->ensureRelatedCompanyExists($related),
            $related instanceof RelatedPerson,
            $related instanceof PersonApplicant => $this->ensureRelatedPersonExists($related),
        };
    }

    /**
     * @throws \InvalidArgumentException If the RelatedCompany does not have a uniqueID set
     */
    private function ensureRelatedCompanyExists(RelatedCompany|CompanyApplicant $related): Business
    {
        throw_if(is_null($related->uniqueID), new InvalidArgumentException('Unable to identify related company.'));

        if ($business = Business::find($this->getFamResource($related->uniqueID))) {
            return $business;
        }

        return tap(
            $this->getApplication()->businesses()->make()->forceFill($related->toNodifi()),
            function (Business $business) use ($related) {
                $business->save();

                $this->setFamResource($related->uniqueID, $business->getKey());
            }
        );
    }

    private function ensureRelatedPersonExists(RelatedPerson|PersonApplicant $related): Person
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
