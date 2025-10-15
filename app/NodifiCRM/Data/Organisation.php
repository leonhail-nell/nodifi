<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Business as BusinessKind;
use Illuminate\Contracts\Support\Arrayable;

final readonly class Organisation implements Arrayable
{
    public function __construct(
        private ?string $recordTypeId,
        private ?string $entityType,
        private ?string $abn,
        private ?string $acn,
        public ?string $name,
    ) {}

    public static function fromBusiness(Business $business): self
    {
        return new self(
            recordTypeId: config('services.salesforce.instances.nodificrm.record_types.account.organisation'),
            entityType: $business->kind_type->label ?? BusinessKind::company()->label,
            abn: $business->abn_number,
            acn: $business->acn_number,
            name: $business->display_name,
        );
    }

    public function toArray(): array
    {
        return [
            'RecordTypeId' => $this->recordTypeId,
            'EntityType__c' => $this->entityType,
            'ABN__c' => $this->abn,
            'ACN__c' => $this->acn,
            'Name' => $this->name,
            'BusinessName__c' => $this->name,
        ];
    }
}
