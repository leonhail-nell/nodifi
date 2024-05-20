<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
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
 */
class EquifaxReport extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'string',
        'user_id' => 'string',
        'group_id' => 'string',
        'report_type' => ReportType::class,
        'current_address' => 'string',
        'status' => Status::class,
        'request' => 'encrypted',
        'response' => 'encrypted',
        'equifax_id' => 'string',
        'score_seeker_report_type' => ScoreSeekerReportType::class,
        'account_type' => 'string',
        'enquiry_amount' => 'float',
        'file_number' => 'string',
        'permission_type' => PermissionType::class,
        'first_name' => 'string',
        'last_name' => 'string',
        'pdf_path' => 'string',
        'form_request' => 'encrypted:array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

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
            set: fn (Money|null $value) => is_null($value) ? $value : $value->getMinorAmount()->toInt(),
        );
    }
}
