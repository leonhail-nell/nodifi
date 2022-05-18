<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\SurplusFundsDisbursementMethod;
use App\Nodifi\Lixi\Resources\FinancialAccount;
use App\Nodifi\Lixi\Resources\PersonName;
use App\Nodifi\Lixi\Resources\Types\FundsDisbursement\BillerDetails;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FundsDisbursement extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Account;

    public ?string $x_Address;

    /** @var float|int|null */
    public $amount;

    public ?BillerDetails $billerDetails;

    public ?DateTimeImmutable $disbursementDate;

    public ?FinancialAccount $accountNumber;

    public ?PersonName $personName;

    public ?SurplusFundsDisbursementMethod $method;

    public ?string $companyName;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'disbursementDate' => $this->parseDate(data_get($parameters, 'disbursementDate')),
            'method' => SurplusFundsDisbursementMethod::tryFrom(data_get($parameters, 'method')),
        ]));
    }
}
