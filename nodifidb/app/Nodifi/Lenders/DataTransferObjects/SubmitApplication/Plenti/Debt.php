<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Liability;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Lookups\Plenti\DebtType;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Debt\Secured;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti\Debt\Unsecured;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

abstract class Debt extends PlentiSubmitApplicationRequest
{
    public Money $balance;

    public Money $claimedLoanAmount;

    public Money $claimedMonthlyRepayment;

    public Money $limit;

    public DebtType $type;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'balance' => Money::make(Arr::get($parameters, 'balance')),
            'claimedLoanAmount' => Money::make(Arr::get($parameters, 'claimedLoanAmount')),
            'claimedMonthlyRepayment' => Money::make(Arr::get($parameters, 'claimedMonthlyRepayment')),
            'limit' => Money::make(Arr::get($parameters, 'limit')),
            'type' => DebtType::from(Arr::get($parameters, 'type')),
        ]));
    }

    public static function fromModel(Loan $loan, Liability $liability): self
    {
        if ($loan->isSecured()) {
            return Secured::fromModel($loan, $liability);
        }

        return Unsecured::fromModel($loan, $liability);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'balance' => (string) $this->balance->toInteger(),
            'claimedLoanAmount' => (string) optional($this->claimedLoanAmount)->toInteger(),
            'claimedMonthlyRepayment' => (string) optional($this->claimedMonthlyRepayment)->toInteger(),
            'limit' => (string) optional($this->limit)->toInteger(),
            'type' => (string) $this->type,
        ]);
    }

    protected function nonZeroMoney($amount): ?Money
    {
        if (blank($amount)) {
            return null;
        }

        return Money::make($amount);
    }
}
