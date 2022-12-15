<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Debt;

use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Lookups\Plenti\DebtType;
use App\Nodifi\Enum\Values\Lookups\Plenti\Provider;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Debt;
use Illuminate\Support\Arr;

class Unsecured extends Debt
{
    public float $interestRate;

    public bool $isClosed = false;

    public bool $isConsolidated = false;

    public ?Provider $provider;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'interestRate' => (float) Arr::get($parameters, 'interestRate'),
            'limit' => $this->nonZeroMoney(Arr::get($parameters, 'limit')),
            'provider' => Provider::tryFrom(Arr::get($parameters, 'provider')),
        ]));
    }

    public static function fromModel(Loan $loan, Liability $liability): self
    {
        return new static([
            'balance' => $liability->amount_owing,
            'claimedLoanAmount' => $liability->amount_financed ?: 0,
            'claimedMonthlyRepayment' => $liability->expenses->sum(
                fn ($item) => ($item->kind) ? static::monthlyValue($item->payment_amount, $item->payment_frequency) : 0,
            ),
            'interestRate' => $liability->interest_rate ?: 0,
            'isClosed' => false,
            'isConsolidated' => filter_var($liability->to_be_paid_out, FILTER_VALIDATE_BOOLEAN),
            'limit' => $liability->credit_limit,
            'provider' => Provider::fromNodifi($liability->financial_institution),
            'type' => DebtType::fromNodifi(data_get($liability, 'kind.name')),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_merge(parent::toArray(), [
            'interestRate' => (float) $this->interestRate,
            'isClosed' => $this->isClosed,
            'isConsolidated' => $this->isConsolidated,
            'provider' => (string) $this->provider,
        ]), fn ($value) => ! blank($value));
    }

    protected static function rules(): array
    {
        return array_merge(parent::rules(), [
            'interestRate' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) {
                    if ($value <= 0) {
                        $fail('Interest rate must be > 0.');
                    }
                },
            ],
        ]);
    }
}
