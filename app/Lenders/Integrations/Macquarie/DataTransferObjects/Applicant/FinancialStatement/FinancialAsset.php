<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\FinancialAssetType;
use App\Models\Application\Asset;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class FinancialAsset extends DataTransferObject
{
    /**
     * Sequence may be instantiated as `null` and set later using `withSequence`
     */
    public ?int $sequence;

    public FinancialAssetType $type;

    public Money $amount;

    public bool $ownedOutrightFlag;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make($parameters['amount']),
            'type' => FinancialAssetType::from($parameters['type']),
        ]));
    }

    public static function fromAsset(Asset $asset): self
    {
        return new self([
            'type' => FinancialAssetType::fromNodifi($asset->kind->parent_kind_id),
            'amount' => $asset->asset_value,
            'ownedOutrightFlag' => ! ($asset->isOwnerOccupied() || ! $asset->liabilities->isEmpty()),
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray(), except: [
            'amount',
            'ownedOutrightFlag',
            'sequence',
        ]), [
            'amount' => $this->amount->toDecimal(),
        ]), 'snake');
    }

    public function withSequence(int $number): static
    {
        $this->sequence = $number;

        return $this;
    }
}
