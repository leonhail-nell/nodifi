<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Lixi\Enum\FinancialAssetType;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasDescription;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset\Shares;
use App\Nodifi\Lixi\Resources\Types\FinancialAccount;
use Illuminate\Support\Str;

class FinancialAsset extends LixiDataTransferObject implements AssetDescriptor
{
    use HasDescription;

    public ?FinancialAccount $accountNumber;

    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?Shares $shares;

    public ?YesNo $transferOwnershipToSMSF;

    public ?FinancialAssetType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'transferOwnershipToSMSF' => YesNo::tryFrom(data_get($parameters, 'transferOwnershipToSMSF')),
            'type' => FinancialAssetType::tryFrom(data_get($parameters, 'type')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'financial_institution' => $this->accountNumber?->financialInstitutionName(),
            'other_institution' => $this->accountNumber?->otherFinancialInstitutionName(),
            'bank_account_name' => $this->accountNumber?->accountName,
            'bank_account_number' => filled($this->accountNumber?->accountNumber)
                ? Str::limit($this->accountNumber->accountNumber, 18, '')
                : null,
            'bsb_number' => filled($this->accountNumber?->BSB)
                ? Str::limit($this->accountNumber->BSB, 18, '')
                : null,
        ];
    }

    public function purchaseKind(): Purchase
    {
        return Purchase::otherNotListed();
    }

    public function toSecurity(): array
    {
        return [
            'kind_id' => $this->purchaseKind()->value,
            'description' => collect([
                $this->description,
                $this->type?->value,
            ])->filter()->implode(' - '),
        ];
    }
}
