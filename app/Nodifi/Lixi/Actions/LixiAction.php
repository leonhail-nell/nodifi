<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Actions\Action;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Http\Request;

/**
 * @property-write  \App\Models\Application\Application  $application
 * @property-read  \App\Nodifi\Lixi\LixiPackage  $package
 * @property-write  \Illuminate\Support\Collection  $famResources
 * @property-write  \App\User  $user
 *
 * @method $this setApplication(\App\Models\Application\Application $application)
 * @method $this setLixiPackage(\App\Nodifi\Lixi\LixiPackage $package)
 * @method $this setUser(\App\User $user)
 * @method $this setFamResource(string $lixiId, int $famId)
 * @method \App\Models\Application\Application getApplication()
 * @method ?string getFamResource(?string $key)
 * @method \App\Nodifi\Lixi\LixiPackage getPackage()
 * @method \App\User getUser()
 * @method \App\Models\Application\ReferralHub|null getReferralHub()
 * @method \App\Nodifi\Enum\Values\Form getReferralType()
 * @method bool hasFamResource(?string $key)
 */
abstract class LixiAction extends Action
{
    protected LixiTraveler $traveler;

    public function __construct(
        protected Request $request,
    ) {}

    public function __invoke(LixiTraveler $traveler, callable $next)
    {
        $this->traveler = $traveler;

        $this->execute();

        return $next($traveler);
    }

    abstract public function execute(): void;

    public function __call($name, $arguments)
    {
        if (method_exists($this->traveler, $name)) {
            return $this->traveler->{$name}(...$arguments);
        }
    }
}
