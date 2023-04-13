<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects\TermsAndConditions;

use App\Http\Helpers\LenderHelpers;
use App\Lenders\Integrations\Plenti\DataTransferObjects\TermsAndConditions;
use App\Models\Application\Application;

class Unsecured extends TermsAndConditions
{
    public ?string $additionalComments;

    public static function fromModel(Application $application): TermsAndConditions
    {
        return new static(LenderHelpers::getCommitmentTerms(
            $application->getCommittedTermsFromGroupSlug('plenti-asset-submission'),
            static::applicableTerms()
        ));
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'additionalComments' => $this->additionalComments,
        ]);
    }
}
