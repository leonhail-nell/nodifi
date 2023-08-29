<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects\Fields;

use App\DataTransferObjects\Lender\Contracts\BuildsFromAttributes;
use App\Lenders\Integrations\Westpac\Enum\BrokerageDetails\FirmType;
use App\Lenders\Integrations\Westpac\Enum\DealType;
use App\Lenders\Integrations\Westpac\Enum\Loan\FinanceType;
use App\Lenders\Integrations\Westpac\Enum\PaymentPeriod\RepaymentIn;
use Spatie\DataTransferObject\DataTransferObject;

class Loan extends DataTransferObject implements BuildsFromAttributes
{
    public ?DealType $dealType;

    public ?FinanceType $financeType;

    public ?FirmType $firmType;

    public ?RepaymentIn $repaymentIn;

    public static function fromAttribute(array $lender, array $parameters): DataTransferObject
    {
        return new static([
            'dealType' => DealType::tryFrom($lender['dealType'] ?? ''),
            'financeType' => FinanceType::tryFrom($lender['financeType'] ?? ''),
            'firmType' => FirmType::tryFrom($lender['firmType'] ?? ''),
            'repaymentIn' => RepaymentIn::tryFrom($lender['repaymentIn'] ?? ''),
        ]);
    }
}
