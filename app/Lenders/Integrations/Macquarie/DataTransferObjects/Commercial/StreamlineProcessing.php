<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Commercial;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\CreditOption;
use App\Lenders\Integrations\Macquarie\Enum\YesNo;
use App\Models\Application\Loan;
use Illuminate\Support\Collection;
use Spatie\DataTransferObject\DataTransferObject;

final class StreamlineProcessing extends DataTransferObject
{
    public YesNo $repaymentAffordability;

    public CreditOption $creditOption;

    public ?YesNo $loanStatement;

    public ?string $financialReference;

    public ?string $accountReference;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            'repaymentAffordability' => $loan->lender->macquarie->repaymentAffordability,
            'creditOption' => $loan->lender->macquarie->creditOption,
            'loanStatement' => $loan->lender->macquarie->loanStatement ?: YesNo::no(),
            'financialReference' => YesNo::tryFrom($loan->lender->macquarie->loanStatement)?->equals(YesNo::no())
                                    ? $loan->lender->macquarie->financialReference
                                    : null,
            'accountReference' => YesNo::tryFrom($loan->lender->macquarie->loanStatement)?->equals(YesNo::no())
                                    ? $loan->lender->macquarie->accountReference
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
