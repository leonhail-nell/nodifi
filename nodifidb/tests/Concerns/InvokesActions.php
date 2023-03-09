<?php

namespace Tests\Concerns;

trait InvokesActions
{
    protected $traveler;

    /**
     * @param  class-string<\App\Contracts\Action>  $action
     */
    public function invokeAction(string $action, $traveler = null): void
    {
        $this->app->make($action)->__invoke($traveler ?: $this->traveler, fn () => true);
    }
}
