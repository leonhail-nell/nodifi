<?php

declare(strict_types=1);

namespace App\Lodata\Models;

use App\Lodata\Enums\Type as LodataEnumsType;
use App\Models\Application\FinancialLog as NodifiFinancialLog;
use Flat3\Lodata\Attributes\LodataBoolean;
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
 * @property-read string|null $kind_name
 */
#[
    LodataIdentifier('FinancialLogs'),
    LodataTypeIdentifier('FinancialLog'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataString(name: 'kind_name', source: 'kind_name'),
    LodataString(name: 'kind_id', source: 'kind_id'),
    LodataInt64(name: 'application_id', source: 'application_id'),
    LodataString(name: 'reference', source: 'reference'),
    LodataString(name: 'description', source: 'description'),
    LodataString(name: 'supplier_name', source: 'supplier_name'),
    LodataString(name: 'supplier_reference', source: 'supplier_reference'),
    LodataEnum(name: 'type', enum: LodataEnumsType::class),
    LodataDouble(name: 'expected_value_ex_gst', source: 'expected_value_ex_gst'),
    LodataDouble(name: 'gst', source: 'gst', computed: true),
    LodataDouble(name: 'expected_total_inc_gst', source: 'expected_total_inc_gst', computed: true),
    LodataDateTimeOffset(name: 'date_settled', source: 'date_settled'),
    LodataBoolean(name: 'paid', source: 'paid', computed: true),
    LodataDateTimeOffset(name: 'date_paid', source: 'date_paid'),
    LodataDouble(name: 'paid_value_inc_gst', source: 'paid_value_inc_gst'),
    LodataDouble(name: 'variance_inc_gst', source: 'variance_inc_gst', computed: true),
    LodataString(name: 'created_by', source: 'created_by'),
    LodataDateTimeOffset(name: 'created_date', source: 'created_date'),
    LodataString(name: 'last_updated_by', source: 'last_updated_by'),
    LodataDateTimeOffset(name: 'last_updated_date', source: 'last_updated_date'),
    LodataDateTimeOffset(name: 'exported_date', source: 'exported_date'),
    LodataString(name: 'external_reference', source: 'external_reference'),
    LodataString(name: 'pdf_url', source: 'pdf_url'),
    LodataString(name: 'applicant_name', source: 'applicant_name', computed: true),
    LodataString(name: 'owner_group_name', source: 'owner_group_name', computed: true),
    LodataString(name: 'owner_user_name', source: 'owner_user_name', computed: true),
]
/**
 * @property-read string $kind_name
 */
class FinancialLog extends NodifiFinancialLog
{
    public $writeable = [
        'application_id',
        'kind_id',
        'description',
        'supplier_name',
        'supplier_reference',
        'expected_value_ex_gst',
        'date_paid',
        'paid_value_inc_gst',
        'pdf_url',
        'type',
        'exported_date',
        'external_reference',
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

    protected function casts(): array
    {
        return [
            'type' => LodataEnumsType::class,
        ];
    }

    protected function reference(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => Str::of((string) $value)->padLeft(8, '0')->toString(),
        );
    }

    protected function kindName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->kind?->name,
        );
    }
}
