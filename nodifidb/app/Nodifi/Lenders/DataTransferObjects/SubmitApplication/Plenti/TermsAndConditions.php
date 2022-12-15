<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Application;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\TermsAndConditions\Secured;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\TermsAndConditions\Unsecured;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;

abstract class TermsAndConditions extends PlentiSubmitApplicationRequest
{
    public bool $creditGuideConfirmation;

    public bool $creditReportingAgreement;

    public bool $privacyAgreement;

    public static function fromModel(Application $application): self
    {
        if ($application->loan->isSecured()) {
            return Secured::fromModel($application);
        }

        return Unsecured::fromModel($application);
    }

    public static function applicableTerms(): array
    {
        return [
            'privacyAgreement' => 'plenti-privacy-001',
            'creditReportingAgreement' => 'plenti-credit-reporting-001',
            'creditGuideConfirmation' => 'plenti-credit-guide-001',
        ];
    }
}
