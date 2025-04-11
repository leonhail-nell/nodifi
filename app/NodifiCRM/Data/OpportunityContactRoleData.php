<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use Illuminate\Contracts\Support\Arrayable;

final readonly class OpportunityContactRoleData implements Arrayable
{
    public function __construct(
        private string $contactId,
        private string $opportunityId,
        private bool $isPrimary = true,
    ) {}

    public function toArray(): array
    {
        return [
            'OpportunityId' => $this->opportunityId,
            'ContactId' => $this->contactId,
            'IsPrimary' => $this->isPrimary,
            'Role' => $this->isPrimary ? 'Applicant' : 'Key Person',
        ];
    }
}
