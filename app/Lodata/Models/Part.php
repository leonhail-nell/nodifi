<?php

declare(strict_types=1);

namespace App\Lodata\Models;

use App\Models\Application\Part as NodifiPart;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[
    LodataIdentifier('Parts'),
    LodataTypeIdentifier('Part'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataString(name: 'application_id', source: 'application_id'),
    LodataString(name: 'kind_id', source: 'kind_id'),
    LodataString(name: 'parent_partable_id', source: 'parent_partable_id'),
    LodataString(name: 'parent_partable_type', source: 'parent_partable_type'),
    LodataString(name: 'child_partable_id', source: 'child_partable_id'),
    LodataString(name: 'child_partable_type', source: 'child_partable_type'),
    LodataString(name: 'priority', source: 'priority'),
    LodataString(name: 'purpose', source: 'metadata->purpose'),
    LodataString(name: 'consolidatedGroupName', source: 'metadata->consolidatedGroupName'),
    LodataString(name: 'metadata_purpose', source: 'metadata_purpose'),
    LodataString(name: 'metadata_consolidatedGroupName', source: 'metadata_consolidatedGroupName'),
]
class Part extends NodifiPart
{
    public $writeable = [
        'application_id',
        'kind_id',
        'parent_partable_id',
        'parent_partable_type',
        'child_partable_id',
        'child_partable_type',
        'priority',
        'metadata->purpose',
        'metadata->consolidatedGroupName',
    ];

    #[LodataRelationship(name: 'Application')]
    public function application(): BelongsTo
    {
        return parent::application();
    }

    #[LodataRelationship(name: 'Kind')]
    public function kind(): BelongsTo
    {
        return parent::kind();
    }
}
