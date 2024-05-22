<?php

declare(strict_types=1);

namespace App\Lodata\Models;

use App\Lodata\Enums;
use App\Lodata\Enums\Type as LodataEnumsType;
use App\Models\Application\Commission as NodifiCommission;
use Flat3\Lodata\Attributes\LodataDateTimeOffset;
use Flat3\Lodata\Attributes\LodataDouble;
use Flat3\Lodata\Attributes\LodataEnum;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataRelationship;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * @property-read string $reference
 */
#[
    LodataIdentifier('Commissions'),
    LodataTypeIdentifier('Commission'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataString(name: 'kind_id', source: 'kind_id', computed: true),
    LodataInt64(name: 'application_id', source: 'application_id', computed: true),
    LodataString(name: 'reference', source: 'reference'),
    LodataString(name: 'description', source: 'description'),
    LodataString(name: 'kind_name', source: 'kind_name'),
    LodataString(name: 'supplier_name', source: 'supplier_name'),
    LodataString(name: 'supplier_reference', source: 'supplier_reference'),
    LodataEnum(name: 'type', enum: Enums\Type::class),
    LodataDouble(name: 'expected_value_ex_gst', source: 'expected_value_ex_gst', computed: true),
    LodataDateTimeOffset(name: 'date_paid', source: 'date_paid'),
    LodataDouble(name: 'paid_value_inc_gst', source: 'paid_value_inc_gst', computed: true),
    LodataDouble(name: 'variance_inc_gst', source: 'variance_inc_gst', computed: true),
    LodataString(name: 'created_by', source: 'created_by'),
    LodataDateTimeOffset(name: 'created_date', source: 'created_date'),
    LodataString(name: 'last_updated_by', source: 'last_updated_by'),
    LodataDateTimeOffset(name: 'last_updated_date', source: 'last_updated_date'),
    LodataDateTimeOffset(name: 'exported_date', source: 'exported_date'),
    LodataString(name: 'external_reference', source: 'external_reference'),
    LodataString(name: 'applicant_name', source: 'applicant_name', computed: true),
    LodataString(name: 'introducer_business', source: 'introducer_business', computed: true),
    LodataString(name: 'introducer_name', source: 'introducer_name', computed: true),
    LodataString(name: 'owner_group_name', source: 'owner_group_name', computed: true),
    LodataString(name: 'owner_user_name', source: 'owner_user_name', computed: true),
    LodataString(name: 'managed_by', source: 'managed_by', computed: true),
    LodataInt64(name: 'partner_split_percentage', source: 'partner_split_percentage', computed: true),
    LodataDouble(name: 'partner_split_value', source: 'partner_split_value', computed: true),
]
class Commission extends NodifiCommission
{
    protected $casts = [
        'type' => LodataEnumsType::class,
    ];

    public $writeable = [
        'kind_id',
        'kind_name',
        'description',
        'supplier_name',
        'supplier_reference',
        'expected_value_ex_gst',
        'date_paid',
        'paid_value_inc_gst',
        'variance_inc_gst',
    ];

    public function kindName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getEnum(Enums\Commission::class, $this->kind_name),
            set: fn () => $this->getEnum(Enums\Commission::class, $this->kind_name)->toNodifi()
        );
    }

    #[LodataRelationship(name: 'Application')]
    public function application(): BelongsTo
    {
        return parent::application();
    }

    public function reference(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Str::of((string) $value)->padLeft(8, '0')->toString(),
        );
    }
}
