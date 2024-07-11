<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Application\Contracts\FamResource;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Money\Money;
use Carbon\Carbon;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * @property \App\Nodifi\Money\Money|null $gst
 * @property \App\Nodifi\Money\Money|null $expected_total_ex_gst
 * @property \Carbon\Carbon|null $date_settled
 * @property string|null $applicant_name
 * @property string|null $introducer_business
 * @property string|null $introducer_name
 * @property string|null $owner_group_name
 * @property string|null $owner_user_name
 * @property \App\Nodifi\Enum\Kinds\Commission $kind_name
 */
class Commission extends Model implements FamResource
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;
    use LogsActivity;

    protected $guarded = [];

    protected $fillable = [
        'application_id',
        'kind_id',
        'reference',
        'description',
        'supplier_name',
        'supplier_reference',
        'type',
        'expected_value_ex_gst',
        'date_paid',
        'paid_value_inc_gst',
        'variance_inc_gst',
        'created_by',
        'created_date',
        'last_updated_by',
        'last_updated_date',
        'exported_date',
        'external_reference',
        'managed_by',
        'partner_split_percentage',
        'partner_split_value',
    ];

    protected $casts = [
        'application_id' => 'string',
        'kind_id' => 'string',
        'reference' => 'integer',
        'description' => 'string',
        'supplier_name' => 'string',
        'supplier_reference' => 'string',
        'expected_value_ex_gst' => 'float',
        'date_paid' => 'datetime',
        'paid_value_inc_gst' => 'float',
        'variance_inc_gst' => 'float',
        'created_by' => 'string',
        'created_date' => 'datetime',
        'last_updated_by' => 'string',
        'last_updated_date' => 'datetime',
        'exported_date' => 'datetime',
        'external_reference' => 'string',
        'managed_by' => 'string',
        'partner_split_percentage' => 'integer',
        'partner_split_value' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    protected function kindName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getEnum(Kinds\Commission::class, $this->kind_id)
        );
    }

    protected function gst(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make($this->expected_value_ex_gst)->multipliedBy(0.1)
        );
    }

    protected function expectedTotalExGst(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make($this->expected_value_ex_gst)->add($this->gst)
        );
    }

    protected function dateSettled(): Attribute
    {
        return Attribute::make(
            get: fn () => Carbon::parse($this->application->settlement_date)
        );
    }

    protected function applicantName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->application->name
        );
    }

    protected function introducerBusiness(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->application->primaryBusiness()?->name
        );
    }

    protected function introducerName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->application->primaryApplicant()?->name
        );
    }

    protected function ownerGroupName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->application->owner?->defaultGroup?->name
        );
    }

    protected function ownerUserName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->application->owner?->name
        );
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->setDescriptionForEvent(fn (string $eventName) => "This model has been {$eventName}")
            ->logAll()
            ->logOnlyDirty();
    }
}
