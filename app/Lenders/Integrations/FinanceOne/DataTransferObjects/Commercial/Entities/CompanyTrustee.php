<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entities;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial\Entity;
use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\CreditHistory;
use App\Models\Application\Business;
use Spatie\DataTransferObject\DataTransferObject;

final class CompanyTrustee extends DataTransferObject
{
    public CreditHistory $creditHistory;

    public Entity $entity;

    public static function fromBusiness(Business $business): self
    {
        return new self([
            'creditHistory' => CreditHistory::fromPerson($business->application->getPrimaryPerson()),
            'entity' => Entity::fromBusiness($business),
        ]);
    }
}
