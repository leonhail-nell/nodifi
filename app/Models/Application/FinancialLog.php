<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Application\Contracts\FamResource;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Money\Money;
use App\Webhooks\Observers\FinancialLogObserver;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * @property-read \App\Models\Application\Application $application
 * @property float|null $gst
 * @property float|null $expected_total_inc_gst
 * @property \Carbon\Carbon|null $date_settled
 * @property bool|null $paid
 * @property string|null $applicant_name
 * @property string|null $owner_group_name
 * @property string|null $owner_user_name
 * @property \App\Nodifi\Enum\Kinds\FinancialLog $kind_name
 * @property-read float $variance_inc_gst
 */
#[ObservedBy(FinancialLogObserver::class)]
class FinancialLog extends Model implements FamResource
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;
    use LogsActivity;

    protected $guarded = [];

    /** @var list<string> */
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
        'created_by',
        'created_date',
        'last_updated_by',
        'last_updated_date',
        'exported_date',
        'external_reference',
    ];

    /**
     * @var array<string, string>
     */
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
        'created_by' => 'string',
        'created_date' => 'datetime',
        'last_updated_by' => 'string',
        'last_updated_date' => 'datetime',
        'exported_date' => 'datetime',
        'external_reference' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Kind, $this>
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->setDescriptionForEvent(fn (string $eventName) => "This model has been {$eventName}")
            ->logAll()
            ->logOnlyDirty();
    }

    protected function kindName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->getEnum(Kinds\FinancialLog::class, $this->kind_id)
        );
    }

    protected function gst(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make($this->expected_total_inc_gst)->minus(Money::make($this->expected_value_ex_gst))->toFloat()
        );
    }

    protected function expectedTotalIncGst(): Attribute
    {
        return Attribute::make(
            get: fn () => Money::make($this->expected_value_ex_gst)->multipliedBy(1.1)->toFloat()
        );
    }

    protected function dateSettled(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->application->settlement_date
        );
    }

    protected function applicantName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->application->name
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

    protected function paid(): Attribute
    {
        return Attribute::make(
            get: fn () => filled($this->date_paid)
        );
    }

    /**
     * `paid_value_inc_gst` - `expected_value_ex_gst (add GST)`
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<float, never>
     */
    protected function varianceIncGst(): Attribute
    {
        return Attribute::get(
            fn () => Money::make($this->paid_value_inc_gst)
                ->minus(Money::make($this->expected_value_ex_gst)->multipliedBy(1.1))->toFloat()
        );
    }
}
