<?php

namespace App\Nodifi\Lixi;

use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Collection;

class LixiTraveler
{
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
        $this->famResources->push([$lixiId => $famId]);

        return $this;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getApplication(): Application
    {
        return $this->application;
    }
}
