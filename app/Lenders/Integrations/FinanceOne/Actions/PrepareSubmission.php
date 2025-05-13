<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Actions;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Company;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Partnership;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\SoleTrader;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\TrustCompany;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\TrustIndividual;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\SubmitApplication as SubmitFinanceOneConsumer;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationType;
use Illuminate\Support\Facades\Log;
use Throwable;

final class PrepareSubmission
{
    public function __invoke(Application $application): void
    {
        try {
            if ($application->loan?->isCommercial()) {
                match (ApplicationType::tryFrom($application->calculation?->application_type)) {
                    ApplicationType::commercialSoleTrader() => SoleTrader::fromApplication($application),
                    ApplicationType::commercialTrustIndividualTrustee() => TrustIndividual::fromApplication($application),
                    ApplicationType::commercialTrustCompanyTrustee() => TrustCompany::fromApplication($application),
                    ApplicationType::commercialPartnership() => Partnership::fromApplication($application),
                    default => Company::fromApplication($application)
                };
            }

            SubmitFinanceOneConsumer::fromApplication($application);
        } catch (Throwable $e) {
            Log::error('Finance One unable to prepare submission.', [
                'errors' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
