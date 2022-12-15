<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\TermsAndConditions;

use App\Http\Helpers\LenderHelpers;
use App\Models\Application\Application;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\TermsAndConditions;

class Secured extends TermsAndConditions
{
    public bool $balloonPaymentConsentConfirmation;

    public static function fromModel(Application $application): TermsAndConditions
    {
        return new static(LenderHelpers::getCommitmentTerms(
            $application->getCommittedTermsFromGroupSlug('plenti-asset-submission'),
            static::applicableTerms()
        ));
    }

    public static function applicableTerms(): array
    {
        return array_merge(parent::applicableTerms(), [
            'balloonPaymentConsentConfirmation' => 'plenti-balloon-001',
        ]);
    }
}
