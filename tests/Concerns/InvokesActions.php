<?php

namespace Tests\Concerns;

use App\Contracts\Action;

trait InvokesActions
{
    protected $traveler;

    /**
     * @param  class-string<Action>  $action
     */
    public function invokeAction(string $action, $traveler = null, array $request = []): void
    {
        $this->app->make($action, [
            'request' => request()->merge($request),
        ])->__invoke($traveler ?: $this->traveler, fn () => true);
    }
}
