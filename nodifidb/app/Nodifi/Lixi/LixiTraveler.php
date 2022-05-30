<?php

namespace App\Nodifi\Lixi;

use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class LixiTraveler
{
    use Makeable;

    protected Application $application;

    protected LixiPackage $package;

    protected Collection $famResources;

    protected User $user;

    public function __construct()
    {
        $this->famResources = collect();
    }

    public function setApplication(Application $application): self
    {
        $this->application = $application;

        return $this;
    }

    public function setLixiPackage(LixiPackage $package): self
    {
        $this->package = $package;

        return $this;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function setFamResource(string $lixiId, int $famId): self
    {
        $this->famResources = $this->famResources->merge([$lixiId => $famId]);

        return $this;
    }

    public function getApplication(): Application
    {
        return $this->application;
    }

    public function getFamResource(?string $key): ?string
    {
        return Arr::get($this->famResources, $key);
    }

    public function getPackage(): LixiPackage
    {
        return $this->package;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function hasFamResource(?string $key): bool
    {
        return $this->application;
        return $this->famResources->has($key);
    }
}
