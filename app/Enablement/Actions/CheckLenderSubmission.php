<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Exceptions\LenderSubmissionValidationException;
use App\Enums\LenderSlug;
use App\Lenders\Integrations\FinanceOne\Actions\PrepareSubmission as FinanceOnePrepareSubmission;
use App\Lenders\Integrations\Money3\Actions\PrepareSubmission as Money3PrepareSubmission;
use App\Lenders\Integrations\MoneyPlace\Actions\PrepareSubmission as MoneyPlacePrepareSubmission;
use App\Lenders\Integrations\Pepper\Actions\PrepareSubmission as PepperPrepareSubmission;
use App\Lenders\Integrations\Plenti\Actions\PrepareSubmission as PlentiPrepareSubmission;
use App\Lenders\Integrations\SocietyOne\Actions\PrepareSubmission as SocietyOnePrepareSubmission;
use App\Lenders\Integrations\Westpac\Actions\PrepareSubmission as WestpacPrepareSubmission;
use App\Lenders\Integrations\Wisr\Actions\PrepareSubmission as WisrPrepareSubmission;
use App\Models\Application\Application;
use Throwable;

final readonly class CheckLenderSubmission
{
    public function __invoke(Application $application): void
    {
        $loan = $application->loan;

        try {
            match (LenderSlug::tryFrom($loan?->actualLender?->slug ?? '')) {
                LenderSlug::Pepper => (new PepperPrepareSubmission())($application),
                LenderSlug::FinanceOne => (new FinanceOnePrepareSubmission())($application),
                LenderSlug::Money3 => (new Money3PrepareSubmission())($application),
                LenderSlug::Plenti => (new PlentiPrepareSubmission())($application),
                LenderSlug::Westpac => (new WestpacPrepareSubmission())($application),
                LenderSlug::SocietyOne => (new SocietyOnePrepareSubmission())($application),
                LenderSlug::MoneyPlace => (new MoneyPlacePrepareSubmission())($application),
                LenderSlug::Wisr => (new WisrPrepareSubmission())($application),
                default => [],
            };
        } catch (Throwable $e) {
            throw LenderSubmissionValidationException::unableToPrepareSubmission($e);
        }
    }
}
