<?php

namespace Database\Seeders\Scenarios;

use App\Enums\LenderSlug;
use App\Models\Application as Models;
use App\Models\Model;
use App\Nodifi\CalculationEngine;
use App\User;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

abstract class SubmissionScenarioSeeder extends Seeder
{
    protected Models\Application $application;

    protected Models\Lender $lender;

    protected Models\Loan $loan;

    protected User $owner;

    abstract protected function createLoan(): Models\Loan;

    abstract protected function createPurchases(): void;

    abstract protected function defaultTarget(): LenderSlug;

    abstract protected function scaffold(): void;

    public function application(): Models\Application
    {
        return $this->application;
    }

    public function run(?LenderSlug $target = null, ?User $user = null): void
    {
        $target ??= $this->defaultTarget();

        Model::unguarded(function () use ($user, $target) {
            $this->lender = Models\Lender::firstWhere('slug', $target->value);
            $this->owner = $user ?: $this->createUserWithConnector($target);
            $this->application = tap($this->createApplication(), function (Models\Application $application) {
                $application->owner()->associate($this->owner->id)->save();
                $application->users()->attach($this->owner);
            });
            $this->loan = tap($this->createLoan(), function (Models\Loan $loan) {
                $loan->actualLender()->associate($this->lender)->save();
            });

            $this->createPurchases();
            $this->scaffold();
        });

        CalculationEngine::calculateValuesInApplication(
            Models\Application::firstWhere('guid', $this->application->guid)
        );
    }

    protected function createApplication(): Models\Application
    {
        return Models\Application::factory()
            ->targetLender()
            ->create();
    }

    private function resolveConnectorState(LenderSlug $target): string
    {
        return match ($target) {
            LenderSlug::Westpac => 'westpac',
            LenderSLug::Capital => 'capital',
            default => throw new InvalidArgumentException("Unable to map lender slug `{$target->name}` to connector factory state.")
        };
    }

    private function createUserWithConnector(LenderSlug $target)
    {
        return User::factory()
            ->has(Models\Connector::factory()->active()->{$this->resolveConnectorState($target)}(), 'ownedConnectors')
            ->active()
            ->create();
    }
}
