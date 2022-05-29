<?php

namespace App\Nodifi\Lixi;

use App\Models\Application\Application;
use App\Nodifi\Lixi\Actions\CreateApplication;
use App\User;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\App;

class TransformLixi
{
    protected LixiPackage $package;

    protected User $user;

    public function __construct(LixiPackage $package, User $user)
    {
        $this->package = $package;
        $this->user = $user;
    }

    public function toNodifi(): Application
    {
        return App::make(Pipeline::class)
            ->send((new LixiTraveler)
                ->setLixiPackage($this->package)
                ->setUser($this->user)
            )
            ->through([
                CreateApplication::class,
            ])
            ->then(fn (LixiTraveler $traveler) => $traveler->getApplication());
    }
}
