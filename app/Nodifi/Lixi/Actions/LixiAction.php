<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Actions\Action;
use App\Nodifi\Lixi\LixiTraveler;
use Illuminate\Http\Request;

/**
 * @mixin \App\Nodifi\Lixi\LixiTraveler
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
