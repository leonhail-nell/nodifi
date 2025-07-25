<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FeeCategory;
use App\Nodifi\Lixi\Enum\FeePaymentTiming;
use App\Nodifi\Lixi\Enum\FeeType;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\PayFeesFrom;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Fee\CreditCard;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Fee\Percentage;
use App\Nodifi\Lixi\Resources\Types\Duration;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

class Fee extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?FinancialAccount $accountNumber;

    /** @var float|int|null */
    public $amount;

    public ?Duration $applicableDuration;

    public ?YesNo $capitaliseFee;

    public ?FeeCategory $category;

    public ?CreditCard $creditCard;

    public ?string $description;

    public ?string $feeCode;

    public ?FrequencyFull $frequency;

    /** @var float|int|null */
    public $GSTAmount;

    public ?YesNo $isDisclosed;

    public ?YesNo $isEstimated;

    /** @var float|int|null */
    public $ITCAmount;

    public ?int $numberOfRepeats;

    public ?YesNo $paid;

    public ?string $payableTo;

    public ?FinancialAccount $payableToAccount;

    public ?PayFeesFrom $payFeesFrom;

    public ?FeePaymentTiming $paymentTiming;

    public ?Percentage $percentage;

    public ?CarbonInterface $startDate;

    public ?FeeType $type;

    public ?YesNo $willNotBeRefundedConsent;

    public ?string $x_Account;

    public ?string $x_FinancialProduct;

    public ?string $x_ProductSet;

    public ?string $x_Security;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'amount' => ($fee = data_get($parameters, 'amount')) ? (float) $fee : null,
            'capitaliseFee' => YesNo::tryFrom(data_get($parameters, 'capitaliseFee')),
            'category' => FeeCategory::tryFrom(data_get($parameters, 'category')),
            'frequency' => FrequencyFull::tryFrom(data_get($parameters, 'frequency')),
            'isDisclosed' => YesNo::tryFrom(data_get($parameters, 'isDisclosed')),
            'isEstimated' => YesNo::tryFrom(data_get($parameters, 'isEstimated')),
            'paid' => YesNo::tryFrom(data_get($parameters, 'paid')),
            'payFeesFrom' => PayFeesFrom::tryFrom(data_get($parameters, 'payFeesFrom')),
            'paymentTiming' => FeePaymentTiming::tryFrom(data_get($parameters, 'paymentTiming')),
            'startDate' => $this->parseDate(data_get($parameters, 'startDate')),
            'type' => FeeType::tryFrom(data_get($parameters, 'type')),
            'willNotBeRefundedConsent' => YesNo::tryFrom(data_get($parameters, 'willNotBeRefundedConsent')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Account',
            'x_FinancialProduct',
            'x_ProductSet',
            'x_Security',
        ];
    }

    public function toMonthly(): ?float
    {
        if (in_array($this->frequency, [
            null,
            FrequencyFull::oneOff(),
            FrequencyFull::seasonal(),
        ])) {
            return null;
        }

        return Money::make($this->amount)->normaliseFrequency(
            $this->frequency,
            Frequency::monthly(),
        )->toFloat();
    }
}
