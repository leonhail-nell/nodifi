<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Actions;

use App\Actions\Action;
use App\Lenders\Integrations\Macquarie\Travelers\SubmissionTraveler;

abstract class ApplicationSubmission extends Action
{
    protected int $sleepBase = 1000;

    protected SubmissionTraveler $traveler;

    /**
     * @param  callable(\App\Lenders\Integrations\Macquarie\Travelers\SubmissionTraveler)  $next
     */
    public function __invoke(SubmissionTraveler $traveler, callable $next)
    {
        $this->traveler = $traveler;

        $this->ensureValidAction();

        $this->execute();

        return $next($traveler);
    }

    abstract public function execute(): void;

    /**
     * @throws \Throwable
     */
    public function ensureValidAction(): self
    {
        return $this;
    }
}
