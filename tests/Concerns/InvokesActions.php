<?php

namespace Tests\Concerns;

trait InvokesActions
{
    protected $traveler;

    /**
     * @param  class-string<\App\Contracts\Action>  $action
     */
    public function invokeAction(string $action, $traveler = null, array $request = []): void
    {
        $this->app->make($action, [
            'request' => request()->merge($request),
        ])->__invoke($traveler ?: $this->traveler, fn () => true);
    }
}
