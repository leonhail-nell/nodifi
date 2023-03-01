<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails;

use App\Models\Application\Liability;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class CreditCard extends DataTransferObject
{
    public Money $balance;

    public bool $closeAccount;

    public string $financialInstitution;

    public bool $isForConsolidation;

    public Money $limit;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'balance' => Money::make($parameters['balance']),
            'limit' => Money::make($parameters['limit']),
        ]));
    }

    public static function fromModel(Liability $liability): self
    {
        return new static([
            'balance' => $liability->amount_owing,
            'closeAccount' => boolval($liability->lender_wisr_close_account),
            'financialInstitution' => $liability->financial_institution,
            'isForConsolidation' => filter_var($liability->to_be_paid_out, FILTER_VALIDATE_BOOLEAN),
            'limit' => $liability->credit_limit,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'balance' => $this->balance->toFloat(),
            'limit' => $this->limit->toFloat(),
        ]);
    }
}
