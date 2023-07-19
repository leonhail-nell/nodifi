<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\CreditOption;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Business;
use Illuminate\Support\Collection;
use Spatie\DataTransferObject\DataTransferObject;

final class StreamlineProcessing extends DataTransferObject
{
    public YesNo $repaymentAffordability;

    public CreditOption $creditOption;

    public ?YesNo $loanStatement;

    public ?string $financialReference;

    public ?string $accountReference;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'repaymentAffordability' => $business->application->loan->lender->macquarie->repaymentAffordability,
            'creditOption' => $business->application->loan->lender->macquarie->creditOption,
            'loanStatement' => $business->application->loan->lender->macquarie->loanStatement,
            'financialReference' => YesNo::tryFrom($business->application->loan->lender->macquarie->loanStatement)?->equals(YesNo::no())
                                    ? $business->application->loan->lender->macquarie->financialReference
                                    : null,
            'accountReference' => YesNo::tryFrom($business->application->loan->lender->macquarie->loanStatement)?->equals(YesNo::no())
                                    ? $business->application->loan->lender->macquarie->accountReference
                                    : null,
        ]);
    }

    public function toArray(): array
    {
        return collect(DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray())), 'snake'))
            ->unless(YesNo::tryFrom($this->loanStatement)?->equals(YesNo::no()),
                fn (Collection $fields) => $fields->except('financial_reference'))
            ->unless(YesNo::tryFrom($this->loanStatement)?->equals(YesNo::no()),
                fn (Collection $fields) => $fields->except('account_reference'))
            ->toArray();
    }
}
