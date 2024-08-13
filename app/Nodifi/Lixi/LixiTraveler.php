<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi;

use App\Models\Application\Application;
use App\Models\Application\ReferralHub;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\Form;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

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
}
