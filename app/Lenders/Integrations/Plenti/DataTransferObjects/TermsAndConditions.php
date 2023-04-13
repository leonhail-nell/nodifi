<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Lenders\Integrations\Plenti\DataTransferObjects\TermsAndConditions\Secured;
use App\Lenders\Integrations\Plenti\DataTransferObjects\TermsAndConditions\Unsecured;
use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Application;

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
