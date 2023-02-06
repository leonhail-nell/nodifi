<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Debt;

use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\Lookups\Plenti\DebtType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Debt;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Illuminate\Support\Arr;

class Secured extends Debt
{
    public bool $payoffFullEveryMonth;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'limit' => $this->nonZeroMoney(Arr::get($parameters, 'limit')),
            'payoffFullEveryMonth' => Arr::get($parameters, 'payoffFullEveryMonth') ?: false,
        ]));
    }

    public static function fromModel(Loan $loan, Liability $liability): self
    {
        return new static([
            'balance' => $liability->amount_owing,
            'claimedLoanAmount' => $liability->amount_financed,
            'claimedMonthlyRepayment' => $liability->expenses->bcsum(
                fn ($item) => NormalisePaymentFrequency::make(Frequency::tryFrom($item->payment_frequency), $item->payment_amount)->toMonthly()
            ),
            'limit' => $liability->credit_limit,
            'payoffFullEveryMonth' => false,
            'type' => DebtType::fromNodifi(data_get($liability, 'kind.name')),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_merge(parent::toArray(), [
            'limit' => (string) optional($this->limit)->toInteger(),
        ]), fn ($value) => ! blank($value));
    }
}
