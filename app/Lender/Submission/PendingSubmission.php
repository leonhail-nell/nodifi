<?php

namespace App\Lender\Submission;

use App\Enums\LenderSlug;
use App\Jobs\LenderSubmitApplication;
use App\Lenders\Exceptions\LenderSubmissionException;
use App\Lenders\Integrations\FinanceOne\Commercial\SubmitApplication as SubmitFinanceOneCommercial;
use App\Lenders\Integrations\FinanceOne\Consumer\SubmitApplication as SubmitFinanceOneConsumer;
use App\Lenders\Integrations\Macquarie\SubmitApplication as SubmitMacquarie;
use App\Lenders\Integrations\Money3\SubmitApplication as SubmitMoney3;
use App\Lenders\Integrations\MoneyPlace\SubmitApplication as SubmitMoneyPlace;
use App\Lenders\Integrations\Morris\SubmitApplication as SubmitMorris;
use App\Lenders\Integrations\NowFinance\SubmitApplication as SubmitNowFinance;
use App\Lenders\Integrations\Pepper\Commercial\SubmitApplication as SubmitPepperCommercial;
use App\Lenders\Integrations\Pepper\Consumer\SubmitApplication as SubmitPepperConsumer;
use App\Lenders\Integrations\Plenti\SubmitApplication as SubmitPlenti;
use App\Lenders\Integrations\SocietyOne\SubmitApplicationFactory as SubmitSocietyOne;
use App\Lenders\Integrations\Westpac\SubmitApplication as SubmitWestpac;
use App\Lenders\Integrations\Wisr\SubmitApplication as SubmitWisr;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\User;
use Illuminate\Support\Traits\Conditionable;
use InvalidArgumentException;

class PendingSubmission
{
    use Conditionable;

    public readonly Lender $lender;

    public readonly Loan $loan;

    /** @var class-string<\App\Lenders\SubmitsApplications> */
    public readonly string $submissionClass;

    protected ?LenderSubmission $lenderSubmission;

    protected ?User $user;

    public function __construct(
        private Application $application,
    ) {
        $this->loan = $this->application->loan;
        $this->lender = $this->loan->actualLender;

        $this->validLenderSubmission();

        $this->submissionClass = $this->resolveSubmissionClass();
    }

    public function forUser(User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function now(): void
    {
        $this->when($this->lenderSubmission, fn () => $this->lenderSubmission->update([
            'status' => LenderSubmissionStatus::lenderSubmissionDispatched(),
        ]));

        LenderSubmitApplication::dispatch(
            $this->application,
            $this->submissionClass,
            $this->user,
            $this->lenderSubmission,
        );
    }

    public function withLenderSubmission(LenderSubmission $lenderSubmission): self
    {
        $this->lenderSubmission = $lenderSubmission;

        return $this;
    }

    /**
     * @return class-string<\App\Lenders\SubmitsApplications>
     *
     * @throws \InvalidArgumentException
     */
    protected function resolveSubmissionClass(): string
    {
        return $this->when(
            $this->loan->isSecured(),
            fn () => $this->resolveSecuredSubmissionClass(),
            fn () => $this->resolveUnsecuredSubmissionClass()
        );
    }

    /**
     * @return class-string<\App\Lenders\SubmitsApplications>
     *
     * @throws \App\Lenders\Exceptions\LenderSubmissionException
     */
    protected function resolveSecuredSubmissionClass(): string
    {
        return match (LenderSlug::tryFrom($this->lender->slug)) {
            LenderSlug::FinanceOne => $this->loan->isConsumer() ? SubmitFinanceOneConsumer::class : SubmitFinanceOneCommercial::class,
            LenderSlug::Morris => SubmitMorris::class,
            LenderSlug::Pepper => $this->loan->isConsumer() ? SubmitPepperConsumer::class : SubmitPepperCommercial::class,
            LenderSlug::Plenti => SubmitPlenti::class,
            LenderSlug::Wisr => SubmitWisr::class,
            LenderSlug::MoneyPlace => SubmitMoneyPlace::class,
            LenderSlug::Money3 => SubmitMoney3::class,
            LenderSlug::Macquarie => SubmitMacquarie::class,
            LenderSlug::Westpac, LenderSlug::Capital => SubmitWestpac::class,
            default => throw LenderSubmissionException::unhandledLender($this->lender->name),
        };
    }

    /**
     * @return class-string<\App\Lenders\SubmitsApplications>
     *
     * @throws \App\Lenders\Exceptions\LenderSubmissionException
     */
    protected function resolveUnsecuredSubmissionClass(): string
    {
        return match (LenderSlug::tryFrom($this->lender->slug)) {
            LenderSlug::NowFinance => SubmitNowFinance::class,
            LenderSlug::Plenti => SubmitPlenti::class,
            LenderSlug::SocietyOne => SubmitSocietyOne::class,
            LenderSlug::Wisr => SubmitWisr::class,
            LenderSlug::MoneyPlace => SubmitMoneyPlace::class,
            LenderSlug::Macquarie => SubmitMacquarie::class,
            LenderSlug::Westpac, LenderSlug::Capital => SubmitWestpac::class,
            default => throw LenderSubmissionException::unhandledLender($this->lender->name),
        };
    }

    /**
     * @throws \InvalidArgumentException
     */
    protected function validLenderSubmission()
    {
        throw_unless($this->lender, new InvalidArgumentException('There is no lender selected.'));
    }
}
