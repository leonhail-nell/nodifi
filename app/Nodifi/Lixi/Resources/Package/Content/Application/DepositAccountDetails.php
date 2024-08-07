<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\DepositAccountType;
use App\Nodifi\Lixi\Enum\DepositInsuranceType;
use App\Nodifi\Lixi\Enum\StatementCycle;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\Commission;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\Interest;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\MaturityInstructions;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\Package;
use App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\Term;
use App\Nodifi\Lixi\Resources\Types\DocumentationInstructions;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;

class DepositAccountDetails extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $accountName;

    public ?PercentOwned $accountOwners;

    public ?Commission $commission;

    public ?DepositInsuranceType $depositInsuranceType;

    public ?DocumentationInstructions $documentationInstructions;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\FeaturesSelected[]|null */
    public ?array $featuresSelected;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\ForeignCurrencyWallet[]|null */
    public ?array $foreignCurrencyWallet;

    /** @var float|int|null */
    public $initialDepositAmount;

    public ?Interest $interest;

    public ?MaturityInstructions $maturityInstructions;

    public ?string $originatorReferenceID;

    public ?Package $package;

    public ?string $productCode;

    public ?string $productName;

    /** @var float|int|null */
    public $proposedAnnualInterestRate;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\RateComposition[]|null */
    public ?array $rateComposition;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\DepositAccountDetails\SourceOfInitialDeposit[]|null */
    public ?array $sourceOfInitialDeposit;

    public ?StatementCycle $statementCycle;

    public ?Term $term;

    public ?DepositAccountType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'depositInsuranceType' => DepositInsuranceType::tryFrom(data_get($parameters, 'depositInsuranceType')),
            'statementCycle' => StatementCycle::tryFrom(data_get($parameters, 'statementCycle')),
            'type' => DepositAccountType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
