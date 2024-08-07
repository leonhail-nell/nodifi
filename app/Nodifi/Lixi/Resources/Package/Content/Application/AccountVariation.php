<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\VariationType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\AddBorrower;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\AddGuarantee;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\AddGuaranteeSecurity;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\AddGuarantor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\AddSecurity;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\BalanceIncrease;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\ChangeLoanTerm;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\ChangeRepaymentAmount;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\ChangeRepaymentFrequency;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\ChangeRepaymentType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\CloseAccount;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\InterestRateDiscount;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\LendingGuaranteeLimitDecrease;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\LendingGuaranteeLimitIncrease;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\LimitIncrease;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\ReduceBalance;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\ReduceLimit;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\ReleaseGuarantee;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\ReleaseGuaranteeSecurity;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\ReleaseGuarantor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\ReleaseSecurity;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\RemoveBorrower;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\SplitAccount;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\SwitchProduct;
use App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\UpdatePartyDetails;

class AccountVariation extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?AddBorrower $addBorrower;

    public ?AddGuarantee $addGuarantee;

    public ?AddGuaranteeSecurity $addGuaranteeSecurity;

    public ?AddGuarantor $addGuarantor;

    public ?AddSecurity $addSecurity;

    public ?BalanceIncrease $balanceIncrease;

    public ?ChangeLoanTerm $changeLoanTerm;

    public ?ChangeRepaymentAmount $changeRepaymentAmount;

    public ?ChangeRepaymentFrequency $changeRepaymentFrequency;

    public ?ChangeRepaymentType $changeRepaymentType;

    public ?CloseAccount $closeAccount;

    public ?InterestRateDiscount $interestRateDiscount;

    public ?LendingGuaranteeLimitDecrease $lendingGuaranteeLimitDecrease;

    public ?LendingGuaranteeLimitIncrease $lendingGuaranteeLimitIncrease;

    public ?LimitIncrease $limitIncrease;

    public ?ReduceBalance $reduceBalance;

    public ?ReduceLimit $reduceLimit;

    public ?ReleaseGuarantee $releaseGuarantee;

    public ?ReleaseGuaranteeSecurity $releaseGuaranteeSecurity;

    public ?ReleaseGuarantor $releaseGuarantor;

    public ?ReleaseSecurity $releaseSecurity;

    public ?RemoveBorrower $removeBorrower;

    public ?SplitAccount $splitAccount;

    public ?SwitchProduct $switchProduct;

    public ?VariationType $type;

    public ?UpdatePartyDetails $updatePartyDetails;

    public ?string $variationDescription;

    public ?string $x_AccountToVary;

    public ?string $x_LendingGuaranteeToVary;

    public ?string $x_PostVariationAccount;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'type' => VariationType::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_AccountToVary',
            'x_LendingGuaranteeToVary',
            'x_PostVariationAccount',
        ];
    }
}
