<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Actions;

use App\Actions\Action;
use App\Lenders\Integrations\FinanceOne\Travelers\SubmissionTraveler;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;

abstract class ApplicationSubmission extends Action
{
    protected int $sleepBase = 1000;

    protected SubmissionTraveler $traveler;

    public function __construct(
        protected Container $app,
        protected Repository $config,
    ) {
    }

    abstract public function execute(): void;

    /**
     * @param  callable(\App\Lenders\Integrations\FinanceOne\Travelers\SubmissionTraveler)  $next
     */
    public function __invoke(SubmissionTraveler $traveler, callable $next)
    {
        $this->traveler = $traveler;

        $this->ensureValidAction();

        $this->execute();

        return $next($traveler);
    }

    /**
     * @throws \Throwable
     */
    public function ensureValidAction(): self
    {
        return $this;
    }
}
