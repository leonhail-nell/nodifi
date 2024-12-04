<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use App\Models\Application\Group;
use App\Models\Application\Person;
use Illuminate\Contracts\Support\Arrayable;

final class PrivacyData implements Arrayable
{
    public function __construct(
        public readonly ?string $companyLegalEntityName,
        public readonly ?string $companyAbn,
        public readonly ?string $companyFullAddress,
        public readonly ?string $customerPhone,
        public readonly ?string $customerName,
    ) {}

    public static function fromGroupAndPerson(Group $group, Person $person): self
    {
        return new self(
            companyLegalEntityName: $group->name,
            companyAbn: $group->abn,
            companyFullAddress: $group->address,
            customerPhone: $person->mobile_phone,
            customerName: $person->name(),
        );
    }

    public function toArray()
    {
        return [
            'companyLegalEntityName' => $this->companyLegalEntityName,
            'companyAbn' => $this->companyAbn,
            'companyFullAddress' => $this->companyFullAddress,
            'customerPhone' => $this->customerPhone,
            'customerName' => $this->customerName,
        ];
    }
}
