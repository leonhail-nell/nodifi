<?php

namespace App\Nodifi\Lixi\Actions;

use App\Nodifi\Lixi\LixiTraveler;

/**
 * @property-write  \App\Models\Application\Application  $application
 * @property-read  \App\Nodifi\Lixi\LixiPackage  $package
 * @property-write  \Illuminate\Support\Collection  $famResources
 * @property-write  \App\User  $user
 *
 * @method  $this  setApplication(\App\Models\Application\Application $application)
 * @method  $this  setLixiPackage(\App\Nodifi\Lixi\LixiPackage $package)
 * @method  $this  setUser(\App\User $user)
 * @method  $this  setFamResource(string $lixiId, int $famId)
 * @method  \App\Models\Application\Application getApplication()
 * @method  ?string  getFamResource(?string $key)
 * @method  \App\Nodifi\Lixi\LixiPackage  getPackage()
 * @method  \App\User  getUser()
 * @method  bool  hasFamResource(?string $key)
 */
abstract class LixiAction extends Action
{
    protected LixiTraveler $traveler;

    public function __construct(LixiTraveler $traveler)
    {
        $this->traveler = $traveler;
    }

    public function __invoke(LixiTraveler $traveler, callable $next)
    {
        static::make($traveler)->execute();

        return $next($traveler);
    }

    public function __call($name, $arguments)
    {
        if (method_exists($this->traveler, $name)) {
            return $this->traveler->{$name}(...$arguments);
        }
    }
}
