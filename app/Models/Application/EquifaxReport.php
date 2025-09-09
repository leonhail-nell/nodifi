<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Application\Builders\EquifaxReportBuilder;
use App\Models\Model;
use App\Nodifi\Money\Money;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property \App\Nodifi\Money\Money|null $price
 * @property string|null $description
 */
class EquifaxReport extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'user_id' => 'string',
        'group_id' => 'string',
        'name' => 'string',
        'description' => 'string',
        'request' => 'encrypted',
        'response' => 'encrypted',
        'form_request' => 'encrypted:array',
        'report_type' => ReportType::class,
        'status' => Status::class,
        'equifax_id' => 'string',
        'pdf_path' => 'string',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\PpsrDetail, $this>
     */
    public function ppsrDetails(): HasMany
    {
        return $this->hasMany(PpsrDetail::class);
    }

    public function newEloquentBuilder($query)
    {
        return new EquifaxReportBuilder($query);
    }

    protected function price(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => is_null($value) ? $value : Money::make($value / 100),
            set: fn (?Money $value) => is_null($value) ? $value : $value->getMinorAmount()->toInt(),
        );
    }

    protected function description(): Attribute
    {
        return Attribute::get(
            fn ($value) => match (true) {
                is_null($this->application) => $value,
                $this->report_type === ReportType::Apply,
                $this->report_type === ReportType::CommercialApply => filled($this->name) ? sprintf('%s - %s', $this->name, $value) : $value,
                default => $value,
            },
        );
    }
}
