<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\DepositAccountType;
use App\Nodifi\Lixi\Enum\StatementCycle;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\Commission;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\Package;
use App\Nodifi\Lixi\Resources\Types\DocumentationInstructions;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DepositAccountDetails extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $initialDepositAmount;

    /** @var float|int|null */
    public $proposedAnnualInterestRate;

    public ?Commission $commission;

    public ?DepositAccountType $type;

    public ?DocumentationInstructions $documentationInstructions;

    public ?Package $package;

    public ?PercentOwned $accountOwners;

    public ?StatementCycle $statementCycle;

    public ?string $accountName;

    public ?string $originatorReferenceID;

    public ?string $productCode;

    public ?string $productName;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\FeaturesSelected[]|null */
    public ?array $featuresSelected;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\SourceOfInitialDeposit[]|null */
    public ?array $sourceOfInitialDeposit;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'statementCycle' => StatementCycle::tryFrom(data_get($parameters, 'statementCycle')),
            'type' => DepositAccountType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
