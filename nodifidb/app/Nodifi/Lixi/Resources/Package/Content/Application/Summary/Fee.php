<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\FeeCategory;
use App\Nodifi\Lixi\Enum\FeePaymentTiming;
use App\Nodifi\Lixi\Enum\FeeType;
use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\Enum\PayFeesFrom;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Fee\CreditCard;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\Fee\Percentage;
use App\Nodifi\Lixi\Resources\Types\Duration;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Fee extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Account;

    public ?string $x_FinancialProduct;

    public ?string $x_ProductSet;

    public ?string $x_Security;

    /** @var float|int|null */
    public $GSTAmount;

    /** @var float|int|null */
    public $ITCAmount;

    /** @var float|int|null */
    public $amount;

    public ?CreditCard $creditCard;

    public ?DateTimeImmutable $startDate;

    public ?Duration $applicableDuration;

    public ?FeeCategory $category;

    public ?FeePaymentTiming $paymentTiming;

    public ?FeeType $type;

    public ?FinancialAccount $accountNumber;

    public ?FinancialAccount $payableToAccount;

    public ?FrequencyFull $frequency;

    public ?PayFeesFrom $payFeesFrom;

    public ?Percentage $percentage;

    public ?YesNo $capitaliseFee;

    public ?YesNo $isDisclosed;

    public ?YesNo $isEstimated;

    public ?YesNo $paid;

    public ?YesNo $willNotBeRefundedConsent;

    public ?int $numberOfRepeats;

    public ?string $description;

    public ?string $feeCode;

    public ?string $payableTo;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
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
}
