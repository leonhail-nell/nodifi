<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FeaturesSelected extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_Applicant;

    public string $chequeBook;

    public string $creditCard;

    public string $debitCard;

    public string $depositBook;

    public string $EFTPOSCard;

    public string $statementEmailDelivery;

    public string $statementPaperDelivery;

    /** @var \App\Nodifi\Lixi\Resources\ExtraFeature[] */
    public array $extraFeature;
}
