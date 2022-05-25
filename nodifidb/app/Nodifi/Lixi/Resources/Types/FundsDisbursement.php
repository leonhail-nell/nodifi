<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\SurplusFundsDisbursementMethod;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\FinancialAccount;
use App\Nodifi\Lixi\Resources\PersonName;
use App\Nodifi\Lixi\Resources\Types\FundsDisbursement\BillerDetails;
use Carbon\CarbonImmutable;

class FundsDisbursement extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?FinancialAccount $accountNumber;

    /** @var float|int|null */
    public $amount;

    public ?BillerDetails $billerDetails;

    public ?string $companyName;

    public ?CarbonImmutable $disbursementDate;

    public ?SurplusFundsDisbursementMethod $method;

    public ?PersonName $personName;

    public ?string $x_Account;

    public ?string $x_Address;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'disbursementDate' => $this->parseDate(data_get($parameters, 'disbursementDate')),
            'method' => SurplusFundsDisbursementMethod::tryFrom(data_get($parameters, 'method')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Account',
            'x_Address',
        ];
    }
}
