<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Actions;

use App\ApplicationForms\Data\Models\UpdateCreditProposalDisclosureData;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use RuntimeException;

class SaveCpddPreference
{
    public function __invoke(
        ApplicationQuote $applicationQuote,
        Lender $lender,
        UpdateCreditProposalDisclosureData $cpddData,
    ): CreditProposalDisclosure {
        $application = $applicationQuote->application;
        $cpdd = $application?->creditProposalDisclosure ?: $application?->creditProposalDisclosures()->save(CreditProposalDisclosure::make()) ?: null;

        throw_if(
            is_null($application) || is_null($cpdd),
            new RuntimeException(sprintf('Failed to find or create CPDD data for application quote `%s`', $applicationQuote->id)),
        );

        $cpdd->lender()->associate($lender);
        $cpdd->update([
            'lender_name' => $lender->name,
            ...$cpddData->toArray(),
        ]);

        return $cpdd->refresh();
    }
}
