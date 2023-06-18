<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\SelfEmployment;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Address;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\PointOfContact;
use App\Lenders\Integrations\FinanceOne\Enum\EntityType;
use App\Models\Application\Income;
use Spatie\DataTransferObject\DataTransferObject;

final class Entity extends DataTransferObject
{
    public ?string $acn;

    public string $abn;

    public object $address;

    public PointOfContact $accountant;

    public string $predominantBusinessActivity;

    public string $tradingName;

    public EntityType $entityType;

    public static function fromIncome(Income $income): self
    {
        return new self([
            'entityType' => $income->lender->financeOne?->entityType ?? EntityType::soleTrader(),
            'tradingName' => $income->business_name,
            'abn' => $income->abn,
            'address' => $income->address ? Address::fromAddress($income->address) : (object) [],
            'predominantBusinessActivity' => $income->nature_of_business,
            'accountant' => PointOfContact::fromReference($income->application->references->first->isAccountant()),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'duration',
            'address',
            'acn',
        ]);
    }
}
