<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DepositAccountDetails extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $productCode;

    public string $productName;

    public float $proposedAnnualInterestRate;

    public string $statementCycle;

    public string $type;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\FeaturesSelected[] */
    public array $featuresSelected;
}
