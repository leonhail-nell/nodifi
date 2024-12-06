<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Documents\CreditProposalDisclosureDocument;
use App\Enablement\Rules\Ruleset;
use Validator;

class ValidateCreditProposalDisclosureDocument
{
    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function __invoke(CreditProposalDisclosureDocument $creditProposalDisclosureDocument): true
    {
        Validator::make($creditProposalDisclosureDocument->data(), Ruleset::creditProposalDisclosure())->validate();

        return true;
    }
}
