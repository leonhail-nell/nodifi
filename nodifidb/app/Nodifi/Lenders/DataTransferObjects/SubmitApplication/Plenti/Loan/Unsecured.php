<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Loan;

use App\Models\Application\Loan as LoanModel;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\Lookups\Plenti\Purpose;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Loan;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class Unsecured extends Loan
{
    public Money $amount;

    public Purpose $purpose;

    public ?string $purposeReason;

    public int $term;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make(Arr::get($parameters, 'amount')),
            'purpose' => Purpose::from(Arr::get($parameters, 'purpose')),
        ]));
    }

    public static function fromModel(LoanModel $loan, ?Purchase $purchase): self
    {
        return new static([
            'amount' => $loan->lender_submission_fields->requiredLoanAmount->toInteger(),
            'purpose' => Purpose::fromNodifi($loan->personal_loan_reason),
            'term' => min($loan->lender_submission_fields->termMonths ?: 0, 60),
            'purposeReason' => $loan->personal_loan_reason,
        ]);
    }

    public function toArray(): array
    {
        return collect([
            'amount' => $this->amount->toInteger(),
            'purpose' => (string) $this->purpose,
            'term' => (string) $this->term,
        ])->when($this->purpose->isOther(), fn (Collection $parameters) => $parameters->merge([
            'purposeReason' => $this->purposeReason,
        ]))->toArray();
    }

    protected static function rules(): array
    {
        return array_merge(parent::rules(), [
            'amount' => [
                function ($attribute, Money $value, $fail) {
                    if ($value->lessThan(Money::make(2001))) {
                        $fail('Unsecured loan amount should be >= $2,001');
                    } elseif ($value->greaterThan(Money::make(50000))) {
                        $fail('Unsecured loan amount should be < $50,000');
                    }
                },
            ],
        ]);
    }
}
