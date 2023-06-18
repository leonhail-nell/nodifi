<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Address;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\PointOfContact;
use App\Models\Application\Business;
use Spatie\DataTransferObject\DataTransferObject;

final class Entity extends DataTransferObject
{
    public string $abn;

    public object $address;

    public ?PointOfContact $accountant;

    public string $predominantBusinessActivity;

    public string $tradingName;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'tradingName' => $business->registered_business_name,
            'abn' => $business->abn_number,
            'address' => $business->addresses->isNotEmpty() ? Address::fromAddress($business->addresses->first()) : (object) [],
            'predominantBusinessActivity' => $business->nature_of_business,
            'accountant' => PointOfContact::fromReference($business->application?->references?->first->isAccountant()),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'duration',
            'address',
            'accountant',
        ]);
    }
}
