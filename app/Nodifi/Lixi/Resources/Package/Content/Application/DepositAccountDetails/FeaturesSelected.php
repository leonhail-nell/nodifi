<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class FeaturesSelected extends LixiDataTransferObject
{
    use Sequenced;

    public ?YesNo $chequeBook;

    public ?YesNo $creditCard;

    public ?YesNo $debitCard;

    public ?YesNo $depositBook;

    public ?YesNo $EFTPOSCard;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\FeaturesSelected\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?YesNo $statementEmailDelivery;

    public ?YesNo $statementPaperDelivery;

    public ?string $x_Applicant;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'EFTPOSCard' => YesNo::tryFrom(data_get($parameters, 'EFTPOSCard')),
            'chequeBook' => YesNo::tryFrom(data_get($parameters, 'chequeBook')),
            'creditCard' => YesNo::tryFrom(data_get($parameters, 'creditCard')),
            'debitCard' => YesNo::tryFrom(data_get($parameters, 'debitCard')),
            'depositBook' => YesNo::tryFrom(data_get($parameters, 'depositBook')),
            'statementEmailDelivery' => YesNo::tryFrom(data_get($parameters, 'statementEmailDelivery')),
            'statementPaperDelivery' => YesNo::tryFrom(data_get($parameters, 'statementPaperDelivery')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Applicant',
        ];
    }
}
